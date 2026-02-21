<?php
declare(strict_types=1);

namespace Hvac\Infrastructure\Persistence\Repositories;

use Hvac\Core\Domain\Entities\Sede;
use Hvac\Core\Domain\Repositories\SedeRepositoryInterface;
use Hvac\Infrastructure\Persistence\Database;
use Hvac\Shared\Exceptions\NotFoundException;
use PDO;
use PDOException;

final class SedeRepositoryMySQL implements SedeRepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function guardar(Sede $sede): Sede
    {
        try {
            if ($sede->getId()) {
                return $this->actualizar($sede);
            }
            return $this->crear($sede);
        } catch (PDOException $e) {
            throw new \RuntimeException('Error al guardar sede: ' . $e->getMessage());
        }
    }

    private function crear(Sede $sede): Sede
    {
        $sql = "INSERT INTO sedes (nombre_sede, direccion, telefono, responsable_nombre, responsable_cargo, estado, created_at)
                VALUES (:nombre, :direccion, :telefono, :resp_nombre, :resp_cargo, :estado, NOW())";
        $stmt = $this->db->prepare($sql);
        $data = $sede->toArray();
        $stmt->execute([
            ':nombre' => $data['nombre_sede'],
            ':direccion' => $data['direccion'],
            ':telefono' => $data['telefono'],
            ':resp_nombre' => $data['responsable_nombre'],
            ':resp_cargo' => $data['responsable_cargo'],
            ':estado' => $data['estado']
        ]);
        $id = (int) $this->db->lastInsertId();
        $reflection = new \ReflectionClass($sede);
        $prop = $reflection->getProperty('id');
        $prop->setAccessible(true);
        $prop->setValue($sede, $id);
        return $sede;
    }

    private function actualizar(Sede $sede): Sede { /* ... */ }

    public function buscarPorId(int $id): ?Sede
    {
        $stmt = $this->db->prepare("SELECT * FROM sedes WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch();
        return $data ? new Sede($data) : null;
    }

    public function obtenerPorId(int $id): Sede
    {
        $sede = $this->buscarPorId($id);
        if (!$sede) throw new NotFoundException("Sede ID $id no encontrada");
        return $sede;
    }

    public function eliminar(int $id): void
    {
        $this->actualizarEstado($id, 'inactiva');
    }

    public function listar(array $filtros = []): array
    {
        $sql = "SELECT * FROM sedes WHERE 1=1";
        $params = [];
        if (!empty($filtros['estado'])) {
            $sql .= " AND estado = :estado";
            $params[':estado'] = $filtros['estado'];
        }
        $sql .= " ORDER BY nombre_sede";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return array_map(fn($d) => new Sede($d), $stmt->fetchAll());
    }

    public function contar(array $filtros = []): int
    {
        $sql = "SELECT COUNT(*) FROM sedes WHERE 1=1";
        // similar
        $stmt = $this->db->query($sql);
        return (int) $stmt->fetchColumn();
    }

    public function actualizarEstado(int $id, string $estado): void
    {
        $sql = "UPDATE sedes SET estado = :estado, updated_at = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id, ':estado' => $estado]);
    }
}