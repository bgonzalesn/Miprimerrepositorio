<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\Repositories;

use Hvac\Core\Domain\Entities\Usuario;
use Hvac\Shared\Exceptions\NotFoundException;

interface UsuarioRepositoryInterface
{
    public function guardar(Usuario $usuario): Usuario;
    public function buscarPorId(int $id): ?Usuario;
    public function obtenerPorId(int $id): Usuario;
    public function buscarPorEmail(string $email): ?Usuario;
    public function buscarPorTokenRecuperacion(string $token): ?Usuario;
    public function listar(array $filtros = []): array;
    public function eliminar(int $id): void;
    public function actualizarUltimoAcceso(int $id): void;
}