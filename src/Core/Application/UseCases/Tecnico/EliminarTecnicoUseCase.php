<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Tecnico;

use Hvac\Core\Domain\Repositories\TecnicoRepositoryInterface;

final class EliminarTecnicoUseCase
{
    public function __construct(
        private TecnicoRepositoryInterface $tecnicoRepository
    ) {}

    public function execute(int $id): void
    {
        $tecnico = $this->tecnicoRepository->obtenerPorId($id);
        $this->tecnicoRepository->actualizarEstado($id, 'inactivo');
    }
}