<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Componente;

use Hvac\Core\Domain\Repositories\ComponenteRepositoryInterface;
use Hvac\Shared\Exceptions\NotFoundException;

final class EliminarComponenteUseCase
{
    public function __construct(
        private ComponenteRepositoryInterface $componenteRepository
    ) {}

    public function execute(int $id): void
    {
        $componente = $this->componenteRepository->obtenerPorId($id);
        // Soft delete: cambiar estado a 'reemplazado' o 'inactivo'
        $this->componenteRepository->actualizarEstado($id, 'reemplazado');
    }
}