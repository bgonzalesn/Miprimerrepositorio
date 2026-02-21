<?php
declare(strict_types=1);

namespace Hvac\Infrastructure\Persistence\Repositories;

use Hvac\Core\Domain\Entities\Componente;
use Hvac\Core\Domain\Repositories\ComponenteRepositoryInterface;
use Hvac\Infrastructure\Persistence\Database;
use Hvac\Shared\Exceptions\NotFoundException;
use PDO;
use PDOException;

final class ComponenteRepositoryMySQL implements ComponenteRepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function guardar(Componente $componente): Componente
    {
        try {
            if ($componente->getId()) {
                return $this->actualizar($componente);
            }
            return $this->crear($componente);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000 && strpos($e->getMessage(), 'numero_serie') !== false) {
                throw new \Hvac\Shared\Exceptions\ValidationException(
                    "El número de serie '{$componente->getNumeroSerie()}' ya existe"
                );
            }
            throw new \RuntimeException(
                'Error al guardar el componente: ' . $e->getMessage(),
                $e->getCode(),
                $e
            );
        }
    }

    private function crear(Componente $componente): Componente
    {
        $sql = "INSERT INTO componentes (
                    tipo_componente, numero_serie, marca, modelo, 
                    capacidad_btu, tipo_refrigerante, consumo_electrico,
                    fecha_fabricacion, estado, created_at
                ) VALUES (
                    :tipo, :numero_serie, :marca, :modelo,
                    :capacidad_btu, :tipo_refrigerante, :consumo_electrico,
                    :fecha_fabricacion, :estado, NOW()
                )";

        $stmt = $this->db->prepare($sql);
        
        $data = $componente->toArray();
        
        $stmt->execute([
            ':tipo' => $data['tipo'],
            ':numero_serie' => $data['numero_serie'],
            ':marca' => $data['marca'],
            ':modelo' => $data['modelo'],
            ':capacidad_btu' => $data['capacidad_btu'],
            ':tipo_refrigerante' => $data['tipo_refrigerante'],
            ':consumo_electrico' => $data['consumo_electrico'],
            ':fecha_fabricacion' => $data['fecha_fabricacion'],
            ':estado' => $data['estado']
        ]);

        $id = (int) $this->db->lastInsertId();
        
        // Usar reflexión para asignar el ID a la entidad
        $reflection = new \ReflectionClass($componente);
        $property = $reflection->getProperty('id');
        $property->setAccessible(true);
        $property->setValue($componente, $id);

        return $componente;
    }

    private function actualizar(Componente $componente): Componente
    {
        $sql = "UPDATE componentes SET
                    marca = :marca,
                    modelo = :modelo,
                    capacidad_btu = :capacidad_btu,
                    tipo_refrigerante = :tipo_refrigerante,
                    consumo_electrico = :consumo_electrico,
                    fecha_fabricacion = :fecha_fabricacion,
                    estado = :estado,
                    updated_at = NOW()
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        
        $data = $componente->toArray();
        
        $stmt->execute([
            ':id' => $data['id'],
            ':marca' => $data['marca'],
            ':modelo' => $data['modelo'],
            ':capacidad_btu' => $data['capacidad_btu'],
            ':tipo_refrigerante' => $data['tipo_refrigerante'],
            ':consumo_electrico' => $data['consumo_electrico'],
            ':fecha_fabricacion' => $data['fecha_fabricacion'],
            ':estado' => $data['estado']
        ]);

        return $componente;
    }

    public function buscarPorId(int $id): ?Componente
    {
        $sql = "SELECT * FROM componentes WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        $data = $stmt->fetch();
        
        return $data ? new Componente($data) : null;
    }

    public function obtenerPorId(int $id): Componente
    {
        $componente = $this->buscarPorId($id);
        if (!$componente) {
            throw new NotFoundException("Componente con ID {$id} no encontrado");
        }
        return $componente;
    }

    public function buscarPorNumeroSerie(string $numeroSerie): ?Componente
    {
        $sql = "SELECT * FROM componentes WHERE numero_serie = :numero_serie";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':numero_serie' => $numeroSerie]);
        
        $data = $stmt->fetch();
        
        return $data ? new Componente($data) : null;
    }

    public function eliminar(int $id): void
    {
        // Soft delete: cambiar estado
        $this->actualizarEstado($id, 'reemplazado');
    }

    public function listar(array $filtros = []): array
    {
        $sql = "SELECT * FROM componentes WHERE 1=1";
        $params = [];

        if (!empty($filtros['tipo'])) {
            $sql .= " AND tipo_componente = :tipo";
            $params[':tipo'] = $filtros['tipo'];
        }

        if (!empty($filtros['estado'])) {
            $sql .= " AND estado = :estado";
            $params[':estado'] = $filtros['estado'];
        }

        if (!empty($filtros['marca'])) {
            $sql .= " AND marca LIKE :marca";
            $params[':marca'] = '%' . $filtros['marca'] . '%';
        }

        if (!empty($filtros['busqueda'])) {
            $sql .= " AND (numero_serie LIKE :busqueda OR marca LIKE :busqueda OR modelo LIKE :busqueda)";
            $params[':busqueda'] = '%' . $filtros['busqueda'] . '%';
        }

        $sql .= " ORDER BY created_at DESC";

        if (!empty($filtros['limit'])) {
            $sql .= " LIMIT :limit";
            $params[':limit'] = $filtros['limit'];
        }

        $stmt = $this->db->prepare($sql);
        
        foreach ($params as $key => $value) {
            if ($key === ':limit') {
                $stmt->bindValue($key, $value, PDO::PARAM_INT);
            } else {
                $stmt->bindValue($key, $value);
            }
        }
        
        $stmt->execute();
        
        return array_map(fn($data) => new Componente($data), $stmt->fetchAll());
    }

    public function contar(array $filtros = []): int
    {
        $sql = "SELECT COUNT(*) FROM componentes WHERE 1=1";
        $params = [];

        if (!empty($filtros['tipo'])) {
            $sql .= " AND tipo_componente = :tipo";
            $params[':tipo'] = $filtros['tipo'];
        }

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
        $sql = "UPDATE componentes SET estado = :estado, updated_at = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':estado' => $estado
        ]);
    }
}