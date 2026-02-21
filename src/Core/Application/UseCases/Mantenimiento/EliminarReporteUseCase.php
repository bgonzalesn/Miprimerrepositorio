<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Mantenimiento;

use Hvac\Core\Domain\Repositories\ReporteRepositoryInterface;

final class EliminarReporteUseCase
{
    public function __construct(
        private ReporteRepositoryInterface $reporteRepository
    ) {}

    public function execute(int $id): void
    {
        $reporte = $this->reporteRepository->obtenerPorId($id);
        // Soft delete: cambiar estado a cancelado
        $this->reporteRepository->actualizarEstado($id, 'cancelado');
    }
}