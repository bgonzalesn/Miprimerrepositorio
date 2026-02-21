<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Componente;

use Hvac\Core\Domain\Repositories\ComponenteRepositoryInterface;

final class ListarComponentesUseCase
{
    public function __construct(
        private ComponenteRepositoryInterface $componenteRepository
    ) {}

    public function execute(array $filtros = []): array
    {
        return $this->componenteRepository->listar($filtros);
    }

    public function contar(array $filtros = []): int
    {
        return $this->componenteRepository->contar($filtros);
    }
}