<?php
declare(strict_types=1);

namespace Hvac\Infrastructure\Persistence\Repositories;

use Hvac\Core\Domain\Entities\ReporteMantenimiento;
use Hvac\Core\Domain\Repositories\ReporteRepositoryInterface;
use Hvac\Infrastructure\Persistence\Database;
use Hvac\Shared\Exceptions\NotFoundException;
use PDO;

final class ReporteRepositoryMySQL implements ReporteRepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function guardar(ReporteMantenimiento $reporte): ReporteMantenimiento
    {
        // Transacción
        $this->db->beginTransaction();
        try {
            if ($reporte->getId()) {
                $this->actualizar($reporte);
            } else {
                $this->insertar($reporte);
            }
            // Guardar colecciones: actividades, mediciones, repuestos, checklist
            $this->guardarActividades($reporte);
            $this->guardarMediciones($reporte);
            $this->guardarRepuestos($reporte);
            $this->guardarChecklist($reporte);
            
            $this->db->commit();
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
        return $reporte;
    }

    private function insertar(ReporteMantenimiento $reporte): void
    {
        $sql = "INSERT INTO reportes_mantenimiento (
                    codigo_reporte, sistema_id, tecnico_id, tipo_mantenimiento,
                    fecha_inicio, fecha_fin, horas_trabajo, observaciones,
                    recomendaciones, firma_digital, estado, proximo_mantenimiento,
                    created_at
                ) VALUES (
                    :codigo, :sistema_id, :tecnico_id, :tipo_mantenimiento,
                    :fecha_inicio, :fecha_fin, :horas_trabajo, :observaciones,
                    :recomendaciones, :firma_digital, :estado, :proximo_mantenimiento,
                    NOW()
                )";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':codigo' => $reporte->getCodigo()->getValor(),
            ':sistema_id' => $reporte->getSistema()->getId(),
            ':tecnico_id' => $reporte->getTecnico()->getId(),
            ':tipo_mantenimiento' => $reporte->getTipoMantenimiento()->getValor(),
            ':fecha_inicio' => $reporte->getFechaInicio()?->format('Y-m-d H:i:s'),
            ':fecha_fin' => $reporte->getFechaFin()?->format('Y-m-d H:i:s'),
            ':horas_trabajo' => $reporte->getHorasTrabajo(),
            ':observaciones' => $reporte->getObservaciones(),
            ':recomendaciones' => $reporte->getRecomendaciones(),
            ':firma_digital' => $reporte->getFirmaDigital(),
            ':estado' => $reporte->getEstado()->getValor(),
            ':proximo_mantenimiento' => $reporte->getProximoMantenimiento()?->format('Y-m-d')
        ]);
        $id = (int) $this->db->lastInsertId();
        $reflection = new \ReflectionClass($reporte);
        $property = $reflection->getProperty('id');
        $property->setAccessible(true);
        $property->setValue($reporte, $id);
    }

    // ... resto de métodos (buscarPorId, listar, etc.)
}