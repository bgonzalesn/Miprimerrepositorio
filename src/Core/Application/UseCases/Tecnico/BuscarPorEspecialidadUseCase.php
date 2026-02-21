<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Tecnico;

use Hvac\Core\Domain\Repositories\TecnicoRepositoryInterface;

final class BuscarPorEspecialidadUseCase
{
    public function __construct(
        private TecnicoRepositoryInterface $tecnicoRepository
    ) {}

    public function execute(string $especialidad): array
    {
        return array_map(
            fn($t) => $t->toArray(),
            $this->tecnicoRepository->buscarPorEspecialidad($especialidad)
        );
    }
}