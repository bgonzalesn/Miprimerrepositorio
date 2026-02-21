<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Sistema;

use Hvac\Core\Domain\Repositories\SistemaRepositoryInterface;

final class ListarSistemasUseCase
{
    public function __construct(
        private SistemaRepositoryInterface $sistemaRepository
    ) {}

    public function execute(array $filtros = []): array
    {
        return $this->sistemaRepository->listar($filtros);
    }

    public function contar(array $filtros = []): int
    {
        return $this->sistemaRepository->contar($filtros);
    }
}