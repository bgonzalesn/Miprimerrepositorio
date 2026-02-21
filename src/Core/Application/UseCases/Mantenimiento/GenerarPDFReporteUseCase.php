<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Mantenimiento;

use Hvac\Core\Domain\Repositories\ReporteRepositoryInterface;
use Hvac\Infrastructure\Services\PDFGeneratorService;

final class GenerarPDFReporteUseCase
{
    public function __construct(
        private ReporteRepositoryInterface $reporteRepository,
        private PDFGeneratorService $pdfGenerator
    ) {}

    public function execute(int $id): string
    {
        $data = (new ObtenerReporteUseCase($this->reporteRepository))->execute($id);
        return $this->pdfGenerator->generarReporteMantenimiento($data);
    }
}