<?php
declare(strict_types=1);

namespace Hvac\Infrastructure\Persistence\Repositories;

use Hvac\Core\Domain\Entities\Sistema;
use Hvac\Core\Domain\Repositories\SistemaRepositoryInterface;
use Hvac\Infrastructure\Persistence\Database;
use Hvac\Shared\Exceptions\NotFoundException;
use PDO;
use PDOException;

final class SistemaRepositoryMySQL implements SistemaRepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function guardar(Sistema $sistema): Sistema
    {
        try {
            if ($sistema->getId()) {
                return $this->actualizar($sistema);
            }
            return $this->crear($sistema);
        } catch (PDOException $e) {
            throw new \RuntimeException(
                'Error al guardar el sistema: ' . $e->getMessage(),
                $e->getCode(),
                $e
            );
        }
    }

    private function crear(Sistema $sistema): Sistema
    {
        $sql = "INSERT INTO sistemas (
                    codigo_sistema, nombre_sistema, tipo_sistema_id, 
                    sede_id, capacidad_total, frecuencia_mantenimiento, 
                    estado, fecha_instalacion, proximo_mantenimiento, created_at
                ) VALUES (
                    :codigo, :nombre, :tipo_sistema_id, 
                    :sede_id, :capacidad_total, :frecuencia, 
                    :estado, :fecha_instalacion, :proximo_mantenimiento, NOW()
                )";

        $stmt = $this->db->prepare($sql);
        
        $data = $sistema->toArray();
        
        $stmt->execute([
            ':codigo' => $data['codigo'],
            ':nombre' => $data['nombre'],
            ':tipo_sistema_id' => $data['tipo_sistema_id'],
            ':sede_id' => $data['sede_id'],
            ':capacidad_total' => $data['capacidad_total'],
            ':frecuencia' => $data['frecuencia_mantenimiento'],
            ':estado' => $data['estado'],
            ':fecha_instalacion' => $data['fecha_instalacion'],
            ':proximo_mantenimiento' => $data['proximo_mantenimiento']
        ]);

        $id = (int) $this->db->lastInsertId();
        
        // Reflejar el ID en la entidad
        $reflection = new \ReflectionClass($sistema);
        $property = $reflection->getProperty('id');
        $property->setAccessible(true);
        $property->setValue($sistema, $id);

        return $sistema;
    }

    private function actualizar(Sistema $sistema): Sistema
    {
        $sql = "UPDATE sistemas SET
                    nombre_sistema = :nombre,
                    tipo_sistema_id = :tipo_sistema_id,
                    sede_id = :sede_id,
                    capacidad_total = :capacidad_total,
                    frecuencia_mantenimiento = :frecuencia,
                    estado = :estado,
                    fecha_instalacion = :fecha_instalacion,
                    proximo_mantenimiento = :proximo_mantenimiento
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        
        $data = $sistema->toArray();
        
        $stmt->execute([
            ':id' => $data['id'],
            ':nombre' => $data['nombre'],
            ':tipo_sistema_id' => $data['tipo_sistema_id'],
            ':sede_id' => $data['sede_id'],
            ':capacidad_total' => $data['capacidad_total'],
            ':frecuencia' => $data['frecuencia_mantenimiento'],
            ':estado' => $data['estado'],
            ':fecha_instalacion' => $data['fecha_instalacion'],
            ':proximo_mantenimiento' => $data['proximo_mantenimiento']
        ]);

        return $sistema;
    }

    public function buscarPorId(int $id): ?Sistema
    {
        $sql = "SELECT * FROM sistemas WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        $data = $stmt->fetch();
        
        return $data ? new Sistema($data) : null;
    }

    public function obtenerPorId(int $id): Sistema
    {
        $sistema = $this->buscarPorId($id);
        
        if (!$sistema) {
            throw new NotFoundException("Sistema con ID {$id} no encontrado");
        }
        
        return $sistema;
    }

    public function buscarPorCodigo(string $codigo): ?Sistema
    {
        $sql = "SELECT * FROM sistemas WHERE codigo_sistema = :codigo";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':codigo' => $codigo]);
        
        $data = $stmt->fetch();
        
        return $data ? new Sistema($data) : null;
    }

    public function eliminar(int $id): void
    {
        // Soft delete - solo cambiar estado
        $sql = "UPDATE sistemas SET estado = 'baja' WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
    }

    public function listar(array $filtros = []): array
    {
        $sql = "SELECT s.*, ts.nombre as tipo_sistema_nombre, 
                       sd.nombre as sede_nombre
                FROM sistemas s
                JOIN tipos_sistema ts ON s.tipo_sistema_id = ts.id
                JOIN sedes sd ON s.sede_id = sd.id
                WHERE 1=1";
        
        $params = [];

        if (!empty($filtros['sede_id'])) {
            $sql .= " AND s.sede_id = :sede_id";
            $params[':sede_id'] = $filtros['sede_id'];
        }

        if (!empty($filtros['tipo_sistema_id'])) {
            $sql .= " AND s.tipo_sistema_id = :tipo_sistema_id";
            $params[':tipo_sistema_id'] = $filtros['tipo_sistema_id'];
        }

        if (!empty($filtros['estado'])) {
            $sql .= " AND s.estado = :estado";
            $params[':estado'] = $filtros['estado'];
        }

        if (!empty($filtros['proximo_mantenimiento'])) {
            $sql .= " AND s.proximo_mantenimiento <= :proximo_mantenimiento";
            $params[':proximo_mantenimiento'] = $filtros['proximo_mantenimiento'];
        }

        $sql .= " ORDER BY s.created_at DESC";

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
        
        return array_map(fn($data) => new Sistema($data), $stmt->fetchAll());
    }

    public function contar(array $filtros = []): int
    {
        $sql = "SELECT COUNT(*) FROM sistemas WHERE 1=1";
        $params = [];

        if (!empty($filtros['sede_id'])) {
            $sql .= " AND sede_id = :sede_id";
            $params[':sede_id'] = $filtros['sede_id'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        
        return (int) $stmt->fetchColumn();
    }

    public function actualizarEstado(int $id, string $estado): void
    {
        $sql = "UPDATE sistemas SET estado = :estado WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':estado' => $estado
        ]);
    }
}