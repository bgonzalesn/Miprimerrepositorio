<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Sistema;

use Hvac\Core\Domain\Repositories\SistemaRepositoryInterface;
use Hvac\Core\Domain\Repositories\ComponenteRepositoryInterface;
use Hvac\Shared\Exceptions\NotFoundException;
use Hvac\Shared\Exceptions\DomainException;

final class AsignarComponenteASistemaUseCase
{
    public function __construct(
        private SistemaRepositoryInterface $sistemaRepository,
        private ComponenteRepositoryInterface $componenteRepository
    ) {}

    public function execute(int $sistemaId, int $componenteId, ?int $capacidadAsignada = null, ?string $zona = null): void
    {
        $sistema = $this->sistemaRepository->obtenerPorId($sistemaId);
        $componente = $this->componenteRepository->obtenerPorId($componenteId);

        // Validar reglas de negocio
        $sistema->asignarComponente($componente, $capacidadAsignada, $zona);

        // Persistir la relación
        $this->sistemaRepository->asignarComponente(
            $sistemaId, 
            $componenteId, 
            $capacidadAsignada, 
            $zona
        );
    }
}