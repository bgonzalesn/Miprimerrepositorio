<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Sistema;

use Hvac\Core\Domain\Repositories\SistemaRepositoryInterface;
use Hvac\Shared\Exceptions\NotFoundException;

final class EliminarSistemaUseCase
{
    public function __construct(
        private SistemaRepositoryInterface $sistemaRepository
    ) {}

    public function execute(int $id): void
    {
        $sistema = $this->sistemaRepository->obtenerPorId($id);
        $this->sistemaRepository->actualizarEstado($id, 'baja');
    }
}