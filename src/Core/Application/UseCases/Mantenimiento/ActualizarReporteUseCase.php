<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Mantenimiento;

use Hvac\Core\Domain\Entities\ReporteMantenimiento;
use Hvac\Core\Domain\Repositories\ReporteRepositoryInterface;
use Hvac\Core\Application\DTOs\ReporteMantenimientoDTO;
use Hvac\Shared\Exceptions\ValidationException;

final class ActualizarReporteUseCase
{
    public function __construct(
        private ReporteRepositoryInterface $reporteRepository
    ) {}

    public function execute(int $id, ReporteMantenimientoDTO $dto): ReporteMantenimiento
    {
        $reporte = $this->reporteRepository->obtenerPorId($id);

        // No permitir cambiar código una vez generado
        if ($dto->codigoReporte && $dto->codigoReporte !== $reporte->getCodigoReporte()->getValor()) {
            throw new ValidationException('No se puede modificar el código del reporte');
        }

        // Actualizar campos permitidos
        $reporte->setObservaciones($dto->observaciones);
        $reporte->setRecomendaciones($dto->recomendaciones);
        $reporte->setFirmaDigital($dto->firmaDigital);
        
        if ($dto->estadoReporte) {
            $reporte->setEstadoReporte($dto->estadoReporte);
        }
        
        if ($dto->fechaFin) {
            $reporte->setFechaFin($dto->fechaFin);
            $reporte->calcularHoras();
        }

        return $this->reporteRepository->guardar($reporte);
    }
}