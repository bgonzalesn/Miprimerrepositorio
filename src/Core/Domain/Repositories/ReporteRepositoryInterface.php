<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\Repositories;

use Hvac\Core\Domain\Entities\ReporteMantenimiento;

interface ReporteRepositoryInterface
{
    public function guardar(ReporteMantenimiento $reporte): ReporteMantenimiento;
    public function buscarPorId(int $id): ?ReporteMantenimiento;
    public function obtenerPorId(int $id): ReporteMantenimiento;
    public function buscarPorCodigo(string $codigo): ?ReporteMantenimiento;
    public function listar(array $filtros = []): array;
    public function contar(array $filtros = []): int;
    public function eliminar(int $id): void;
}