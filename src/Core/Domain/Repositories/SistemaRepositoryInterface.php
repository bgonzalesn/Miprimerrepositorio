<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\Repositories;

use Hvac\Core\Domain\Entities\Sistema;
use Hvac\Shared\Exceptions\NotFoundException;

interface SistemaRepositoryInterface
{
    public function guardar(Sistema $sistema): Sistema;
    public function buscarPorId(int $id): ?Sistema;
    public function obtenerPorId(int $id): Sistema;
    public function buscarPorCodigo(string $codigo): ?Sistema;
    public function eliminar(int $id): void;
    public function listar(array $filtros = []): array;
    public function contar(array $filtros = []): int;
    public function actualizarEstado(int $id, string $estado): void;
}

// En SistemaRepositoryInterface.php
public function asignarComponente(int $sistemaId, int $componenteId, ?int $capacidadAsignada = null, ?string $zona = null): void;
public function obtenerComponentesPorSistema(int $sistemaId): array;
public function desasignarComponente(int $sistemaId, int $componenteId): void;