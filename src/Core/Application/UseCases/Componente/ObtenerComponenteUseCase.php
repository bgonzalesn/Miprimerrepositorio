<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Componente;

use Hvac\Core\Domain\Entities\Componente;
use Hvac\Core\Domain\Repositories\ComponenteRepositoryInterface;
use Hvac\Shared\Exceptions\NotFoundException;

final class ObtenerComponenteUseCase
{
    public function __construct(
        private ComponenteRepositoryInterface $componenteRepository
    ) {}

    public function execute(int $id): Componente
    {
        return $this->componenteRepository->obtenerPorId($id);
    }
}