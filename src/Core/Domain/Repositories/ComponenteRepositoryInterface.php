<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\Repositories;

use Hvac\Core\Domain\Entities\Componente;
use Hvac\Shared\Exceptions\NotFoundException;

interface ComponenteRepositoryInterface
{
    public function guardar(Componente $componente): Componente;
    public function buscarPorId(int $id): ?Componente;
    public function obtenerPorId(int $id): Componente;
    public function buscarPorNumeroSerie(string $numeroSerie): ?Componente;
    public function eliminar(int $id): void;
    public function listar(array $filtros = []): array;
    public function contar(array $filtros = []): int;
    public function actualizarEstado(int $id, string $estado): void;
}