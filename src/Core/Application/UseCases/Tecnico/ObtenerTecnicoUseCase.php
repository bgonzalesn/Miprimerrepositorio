<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Tecnico;

use Hvac\Core\Domain\Entities\Tecnico;
use Hvac\Core\Domain\Repositories\TecnicoRepositoryInterface;

final class ObtenerTecnicoUseCase
{
    public function __construct(
        private TecnicoRepositoryInterface $tecnicoRepository
    ) {}

    public function execute(int $id): Tecnico
    {
        return $this->tecnicoRepository->obtenerPorId($id);
    }
}