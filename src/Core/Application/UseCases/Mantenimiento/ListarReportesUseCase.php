<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Mantenimiento;

use Hvac\Core\Domain\Repositories\ReporteRepositoryInterface;

final class ListarReportesUseCase
{
    public function __construct(
        private ReporteRepositoryInterface $reporteRepository
    ) {}

    public function execute(array $filtros = []): array
    {
        return $this->reporteRepository->listar($filtros);
    }

    public function contar(array $filtros = []): int
    {
        return $this->reporteRepository->contar($filtros);
    }
}