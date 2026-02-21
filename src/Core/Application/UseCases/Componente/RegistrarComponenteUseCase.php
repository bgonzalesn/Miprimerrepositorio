<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Componente;

use Hvac\Core\Domain\Entities\Componente;
use Hvac\Core\Domain\Repositories\ComponenteRepositoryInterface;
use Hvac\Core\Application\DTOs\ComponenteDTO;
use Hvac\Shared\Exceptions\ValidationException;

final class RegistrarComponenteUseCase
{
    public function __construct(
        private ComponenteRepositoryInterface $componenteRepository
    ) {}

    public function execute(ComponenteDTO $dto): Componente
    {
        // Validar que el número de serie no esté duplicado
        $existente = $this->componenteRepository->buscarPorNumeroSerie($dto->numeroSerie);
        if ($existente) {
            throw new ValidationException(
                "El número de serie '{$dto->numeroSerie}' ya está registrado"
            );
        }

        // Crear entidad
        $componente = new Componente([
            'tipo' => $dto->tipo,
            'numero_serie' => $dto->numeroSerie,
            'marca' => $dto->marca,
            'modelo' => $dto->modelo,
            'capacidad_btu' => $dto->capacidadBTU,
            'tipo_refrigerante' => $dto->tipoRefrigerante,
            'consumo_electrico' => $dto->consumoElectrico,
            'fecha_fabricacion' => $dto->fechaFabricacion,
            'estado' => $dto->estado
        ]);

        // Guardar
        return $this->componenteRepository->guardar($componente);
    }
}