<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Tecnico;

use Hvac\Core\Domain\Repositories\TecnicoRepositoryInterface;

final class ListarTecnicosUseCase
{
    public function __construct(
        private TecnicoRepositoryInterface $tecnicoRepository
    ) {}

    public function execute(array $filtros = []): array
    {
        return $this->tecnicoRepository->listar($filtros);
    }

    public function contar(array $filtros = []): int
    {
        return $this->tecnicoRepository->contar($filtros);
    }
}