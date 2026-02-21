<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Sistema;

use Hvac\Core\Domain\Entities\Sistema;
use Hvac\Core\Domain\Repositories\SistemaRepositoryInterface;
use Hvac\Shared\Exceptions\NotFoundException;

final class ObtenerSistemaUseCase
{
    public function __construct(
        private SistemaRepositoryInterface $sistemaRepository
    ) {}

    public function execute(int $id): Sistema
    {
        return $this->sistemaRepository->obtenerPorId($id);
    }
}