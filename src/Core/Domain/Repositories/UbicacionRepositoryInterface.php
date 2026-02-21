<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\Repositories;

use Hvac\Core\Domain\Entities\Ubicacion;
use Hvac\Shared\Exceptions\NotFoundException;

interface UbicacionRepositoryInterface
{
    public function guardar(Ubicacion $ubicacion): Ubicacion;
    public function buscarPorId(int $id): ?Ubicacion;
    public function obtenerPorId(int $id): Ubicacion;
    public function eliminar(int $id): void; // físico o lógico según reglas
    public function listar(array $filtros = []): array;
    public function listarPorSede(int $sedeId): array;
    public function contar(array $filtros = []): int;
}