<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Mantenimiento;

use Hvac\Core\Domain\Repositories\ReporteRepositoryInterface;

final class ObtenerReporteUseCase
{
    public function __construct(
        private ReporteRepositoryInterface $reporteRepository
    ) {}

    public function execute(int $id): array
    {
        $reporte = $this->reporteRepository->obtenerPorId($id);
        
        // Cargar relaciones
        $actividades = $this->reporteRepository->obtenerActividadesPorReporte($id);
        $mediciones = $this->reporteRepository->obtenerMedicionesPorReporte($id);
        $repuestos = $this->reporteRepository->obtenerRepuestosPorReporte($id);
        $checklist = $this->reporteRepository->obtenerChecklistPorReporte($id);

        return [
            'reporte' => $reporte->toArray(),
            'actividades' => array_map(fn($a) => $a->toArray(), $actividades),
            'mediciones' => array_map(fn($m) => $m->toArray(), $mediciones),
            'repuestos' => array_map(fn($r) => $r->toArray(), $repuestos),
            'checklist' => array_map(fn($c) => $c->toArray(), $checklist)
        ];
    }
}