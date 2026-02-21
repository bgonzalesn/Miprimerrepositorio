<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Ubicacion;

use Hvac\Core\Domain\Entities\Ubicacion;
use Hvac\Core\Domain\Repositories\UbicacionRepositoryInterface;
use Hvac\Core\Domain\Repositories\SedeRepositoryInterface;
use Hvac\Core\Application\DTOs\UbicacionDTO;
use Hvac\Shared\Exceptions\ValidationException;

final class RegistrarUbicacionUseCase
{
    public function __construct(
        private UbicacionRepositoryInterface $ubicacionRepository,
        private SedeRepositoryInterface $sedeRepository
    ) {}

    public function execute(UbicacionDTO $dto): Ubicacion
    {
        // Verificar que la sede exista
        $sede = $this->sedeRepository->obtenerPorId($dto->sedeId);

        $ubicacion = new Ubicacion([
            'sede_id' => $dto->sedeId,
            'tipo_ubicacion' => $dto->tipoUbicacion,
            'numero_piso' => $dto->numeroPiso,
            'descripcion' => $dto->descripcion
        ]);

        return $this->ubicacionRepository->guardar($ubicacion);
    }
}