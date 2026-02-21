<?php
declare(strict_types=1);

namespace Hvac\Infrastructure\Persistence\Repositories;

use Hvac\Core\Domain\Entities\Tecnico;
use Hvac\Core\Domain\Repositories\TecnicoRepositoryInterface;
use Hvac\Infrastructure\Persistence\Database;
use Hvac\Shared\Exceptions\NotFoundException;
use PDO;
use PDOException;

final class TecnicoRepositoryMySQL implements TecnicoRepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function guardar(Tecnico $tecnico): Tecnico
    {
        try {
            if ($tecnico->getId()) {
                return $this->actualizar($tecnico);
            }
            return $this->crear($tecnico);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                if (strpos($e->getMessage(), 'documento_identidad')) {
                    throw new \Hvac\Shared\Exceptions\ValidationException(
                        "El documento '{$tecnico->getDocumentoIdentidad()}' ya está registrado"
                    );
                }
                if (strpos($e->getMessage(), 'email')) {
                    throw new \Hvac\Shared\Exceptions\ValidationException(
                        "El email '{$tecnico->getEmail()}' ya está registrado"
                    );
                }
            }
            throw new \RuntimeException('Error al guardar técnico: ' . $e->getMessage());
        }
    }

    private function crear(Tecnico $tecnico): Tecnico
    {
        $sql = "INSERT INTO tecnicos (
                    nombre_completo, documento_identidad, licencia, especialidad,
                    telefono, email, estado, created_at
                ) VALUES (
                    :nombre, :documento, :licencia, :especialidad,
                    :telefono, :email, :estado, NOW()
                )";
        $stmt = $this->db->prepare($sql);
        $data = $tecnico->toArray();
        $stmt->execute([
            ':nombre' => $data['nombre_completo'],
            ':documento' => $data['documento_identidad'],
            ':licencia' => $data['licencia'],
            ':especialidad' => $data['especialidad'],
            ':telefono' => $data['telefono'],
            ':email' => $data['email'],
            ':estado' => $data['estado']
        ]);
        $id = (int) $this->db->lastInsertId();
        
        $reflection = new \ReflectionClass($tecnico);
        $property = $reflection->getProperty('id');
        $property->setAccessible(true);
        $property->setValue($tecnico, $id);
        
        return $tecnico;
    }

    private function actualizar(Tecnico $tecnico): Tecnico
    {
        $sql = "UPDATE tecnicos SET
                    nombre_completo = :nombre,
                    licencia = :licencia,
                    especialidad = :especialidad,
                    telefono = :telefono,
                    email = :email,
                    estado = :estado,
                    updated_at = NOW()
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $data = $tecnico->toArray();
        $stmt->execute([
            ':id' => $data['id'],
            ':nombre' => $data['nombre_completo'],
            ':licencia' => $data['licencia'],
            ':especialidad' => $data['especialidad'],
            ':telefono' => $data['telefono'],
            ':email' => $data['email'],
            ':estado' => $data['estado']
        ]);
        return $tecnico;
    }

    public function buscarPorId(int $id): ?Tecnico
    {
        $sql = "SELECT * FROM tecnicos WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch();
        return $data ? new Tecnico($data) : null;
    }

    public function obtenerPorId(int $id): Tecnico
    {
        $tecnico = $this->buscarPorId($id);
        if (!$tecnico) {
            throw new NotFoundException("Técnico con ID {$id} no encontrado");
        }
        return $tecnico;
    }

    public function buscarPorDocumento(string $documento): ?Tecnico
    {
        $sql = "SELECT * FROM tecnicos WHERE documento_identidad = :documento";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':documento' => $documento]);
        $data = $stmt->fetch();
        return $data ? new Tecnico($data) : null;
    }

    public function buscarPorEmail(string $email): ?Tecnico
    {
        $sql = "SELECT * FROM tecnicos WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        $data = $stmt->fetch();
        return $data ? new Tecnico($data) : null;
    }

    public function eliminar(int $id): void
    {
        $this->actualizarEstado($id, 'inactivo');
    }

    public function listar(array $filtros = []): array
    {
        $sql = "SELECT * FROM tecnicos WHERE 1=1";
        $params = [];

        if (!empty($filtros['estado'])) {
            $sql .= " AND estado = :estado";
            $params[':estado'] = $filtros['estado'];
        }

        if (!empty($filtros['especialidad'])) {
            $sql .= " AND especialidad LIKE :especialidad";
            $params[':especialidad'] = '%' . $filtros['especialidad'] . '%';
        }

        if (!empty($filtros['busqueda'])) {
            $sql .= " AND (nombre_completo LIKE :busqueda OR documento_identidad LIKE :busqueda)";
            $params[':busqueda'] = '%' . $filtros['busqueda'] . '%';
        }

        $sql .= " ORDER BY nombre_completo";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        
        return array_map(fn($d) => new Tecnico($d), $stmt->fetchAll());
    }

    public function contar(array $filtros = []): int
    {
        $sql = "SELECT COUNT(*) FROM tecnicos WHERE 1=1";
        $params = [];
        
        if (!empty($filtros['estado'])) {
            $sql .= " AND estado = :estado";
            $params[':estado'] = $filtros['estado'];
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        
        return (int) $stmt->fetchColumn();
    }

    public function actualizarEstado(int $id, string $estado): void
    {
        $sql = "UPDATE tecnicos SET estado = :estado, updated_at = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id, ':estado' => $estado]);
    }

    public function buscarPorEspecialidad(string $especialidad): array
    {
        return $this->listar(['especialidad' => $especialidad, 'estado' => 'activo']);
    }
}