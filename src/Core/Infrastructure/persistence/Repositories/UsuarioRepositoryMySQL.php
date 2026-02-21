<?php
declare(strict_types=1);

namespace Hvac\Infrastructure\Persistence\Repositories;

use Hvac\Core\Domain\Entities\Usuario;
use Hvac\Core\Domain\Repositories\UsuarioRepositoryInterface;
use Hvac\Infrastructure\Persistence\Database;
use Hvac\Shared\Exceptions\NotFoundException;
use PDO;
use PDOException;

final class UsuarioRepositoryMySQL implements UsuarioRepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function guardar(Usuario $usuario): Usuario
    {
        try {
            if ($usuario->getId()) {
                return $this->actualizar($usuario);
            }
            return $this->crear($usuario);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                if (strpos($e->getMessage(), 'email')) {
                    throw new \Hvac\Shared\Exceptions\ValidationException(
                        "El email '{$usuario->getEmail()}' ya está registrado"
                    );
                }
            }
            throw new \RuntimeException('Error al guardar usuario: ' . $e->getMessage());
        }
    }

    private function crear(Usuario $usuario): Usuario
    {
        $sql = "INSERT INTO usuarios (
                    tecnico_id, email, password, rol, activo, 
                    ultimo_acceso, token_recuperacion, token_expiracion, created_at
                ) VALUES (
                    :tecnico_id, :email, :password, :rol, :activo,
                    :ultimo_acceso, :token_recuperacion, :token_expiracion, NOW()
                )";
        
        $stmt = $this->db->prepare($sql);
        $data = $this->extractData($usuario);
        
        $stmt->execute([
            ':tecnico_id' => $data['tecnico_id'],
            ':email' => $data['email'],
            ':password' => $data['password'],
            ':rol' => $data['rol'],
            ':activo' => $data['activo'],
            ':ultimo_acceso' => $data['ultimo_acceso'],
            ':token_recuperacion' => $data['token_recuperacion'],
            ':token_expiracion' => $data['token_expiracion']
        ]);

        $id = (int) $this->db->lastInsertId();
        
        $reflection = new \ReflectionClass($usuario);
        $property = $reflection->getProperty('id');
        $property->setAccessible(true);
        $property->setValue($usuario, $id);

        return $usuario;
    }

    private function actualizar(Usuario $usuario): Usuario
    {
        $sql = "UPDATE usuarios SET
                    tecnico_id = :tecnico_id,
                    email = :email,
                    password = :password,
                    rol = :rol,
                    activo = :activo,
                    ultimo_acceso = :ultimo_acceso,
                    token_recuperacion = :token_recuperacion,
                    token_expiracion = :token_expiracion,
                    updated_at = NOW()
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $data = $this->extractData($usuario);
        $data['id'] = $usuario->getId();

        $stmt->execute([
            ':id' => $data['id'],
            ':tecnico_id' => $data['tecnico_id'],
            ':email' => $data['email'],
            ':password' => $data['password'],
            ':rol' => $data['rol'],
            ':activo' => $data['activo'],
            ':ultimo_acceso' => $data['ultimo_acceso'],
            ':token_recuperacion' => $data['token_recuperacion'],
            ':token_expiracion' => $data['token_expiracion']
        ]);

        return $usuario;
    }

    private function extractData(Usuario $usuario): array
    {
        return [
            'tecnico_id' => $usuario->getTecnicoId(),
            'email' => $usuario->getEmail()->getValor(),
            'password' => $usuario->getPassword()->getValor(),
            'rol' => $usuario->getRol()->getValor(),
            'activo' => $usuario->isActivo() ? 1 : 0,
            'ultimo_acceso' => $usuario->getUltimoAcceso()?->format('Y-m-d H:i:s'),
            'token_recuperacion' => $usuario->getTokenRecuperacion(),
            'token_expiracion' => $usuario->getTokenExpiracion()?->format('Y-m-d H:i:s')
        ];
    }

    public function buscarPorId(int $id): ?Usuario
    {
        $sql = "SELECT * FROM usuarios WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch();
        return $data ? $this->hydrate($data) : null;
    }

    public function obtenerPorId(int $id): Usuario
    {
        $usuario = $this->buscarPorId($id);
        if (!$usuario) {
            throw new NotFoundException("Usuario con ID {$id} no encontrado");
        }
        return $usuario;
    }

    public function buscarPorEmail(string $email): ?Usuario
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        $data = $stmt->fetch();
        return $data ? $this->hydrate($data) : null;
    }

    public function buscarPorTokenRecuperacion(string $token): ?Usuario
    {
        $sql = "SELECT * FROM usuarios 
                WHERE token_recuperacion = :token 
                AND token_expiracion > NOW()";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':token' => $token]);
        $data = $stmt->fetch();
        return $data ? $this->hydrate($data) : null;
    }

    public function listar(array $filtros = []): array
    {
        $sql = "SELECT u.*, t.nombre_completo as tecnico_nombre 
                FROM usuarios u
                LEFT JOIN tecnicos t ON u.tecnico_id = t.id
                WHERE 1=1";
        $params = [];

        if (!empty($filtros['rol'])) {
            $sql .= " AND u.rol = :rol";
            $params[':rol'] = $filtros['rol'];
        }

        if (isset($filtros['activo'])) {
            $sql .= " AND u.activo = :activo";
            $params[':activo'] = $filtros['activo'] ? 1 : 0;
        }

        if (!empty($filtros['busqueda'])) {
            $sql .= " AND (u.email LIKE :busqueda OR t.nombre_completo LIKE :busqueda)";
            $params[':busqueda'] = '%' . $filtros['busqueda'] . '%';
        }

        $sql .= " ORDER BY u.id DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        
        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    public function eliminar(int $id): void
    {
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
    }

    public function actualizarUltimoAcceso(int $id): void
    {
        $sql = "UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
    }

    private function hydrate(array $data): Usuario
    {
        // Convertir 'activo' de int a bool
        if (isset($data['activo'])) {
            $data['activo'] = (bool) $data['activo'];
        }
        
        // Asegurar que password es string
        if (isset($data['password'])) {
            $data['password'] = (string) $data['password'];
        }
        
        return new Usuario($data);
    }
}