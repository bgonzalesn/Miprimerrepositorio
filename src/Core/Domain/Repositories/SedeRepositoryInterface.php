<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\Repositories;

use Hvac\Core\Domain\Entities\Sede;
use Hvac\Shared\Exceptions\NotFoundException;

interface SedeRepositoryInterface
{
    public function guardar(Sede $sede): Sede;
    public function buscarPorId(int $id): ?Sede;
    public function obtenerPorId(int $id): Sede;
    public function eliminar(int $id): void; // soft delete (cambiar estado)
    public function listar(array $filtros = []): array;
    public function contar(array $filtros = []): int;
    public function actualizarEstado(int $id, string $estado): void;
}