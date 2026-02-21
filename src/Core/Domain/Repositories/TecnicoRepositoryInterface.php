<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\Repositories;

use Hvac\Core\Domain\Entities\Tecnico;
use Hvac\Shared\Exceptions\NotFoundException;

interface TecnicoRepositoryInterface
{
    public function guardar(Tecnico $tecnico): Tecnico;
    public function buscarPorId(int $id): ?Tecnico;
    public function obtenerPorId(int $id): Tecnico;
    public function buscarPorDocumento(string $documento): ?Tecnico;
    public function buscarPorEmail(string $email): ?Tecnico;
    public function eliminar(int $id): void; // soft delete (cambiar estado)
    public function listar(array $filtros = []): array;
    public function contar(array $filtros = []): int;
    public function actualizarEstado(int $id, string $estado): void;
    public function buscarPorEspecialidad(string $especialidad): array;
}