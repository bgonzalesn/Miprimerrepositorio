<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Sede;

use Hvac\Core\Domain\Entities\Sede;
use Hvac\Core\Domain\Repositories\SedeRepositoryInterface;
use Hvac\Core\Application\DTOs\SedeDTO;
use Hvac\Shared\Exceptions\ValidationException;

final class RegistrarSedeUseCase
{
    public function __construct(
        private SedeRepositoryInterface $sedeRepository
    ) {}

    public function execute(SedeDTO $dto): Sede
    {
        // Validación de nombre único (opcional)
        // $existente = $this->sedeRepository->buscarPorNombre($dto->nombreSede);
        // if ($existente) throw new ValidationException('Ya existe una sede con ese nombre');

        $sede = new Sede([
            'nombre_sede' => $dto->nombreSede,
            'direccion' => $dto->direccion,
            'telefono' => $dto->telefono,
            'responsable_nombre' => $dto->responsableNombre,
            'responsable_cargo' => $dto->responsableCargo,
            'estado' => $dto->estado
        ]);

        return $this->sedeRepository->guardar($sede);
    }
}