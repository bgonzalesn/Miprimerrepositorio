<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Componente;

use Hvac\Core\Domain\Entities\Componente;
use Hvac\Core\Domain\Repositories\ComponenteRepositoryInterface;
use Hvac\Core\Application\DTOs\ComponenteDTO;
use Hvac\Shared\Exceptions\ValidationException;
use Hvac\Shared\Exceptions\NotFoundException;

final class ActualizarComponenteUseCase
{
    public function __construct(
        private ComponenteRepositoryInterface $componenteRepository
    ) {}

    public function execute(int $id, ComponenteDTO $dto): Componente
    {
        $componente = $this->componenteRepository->obtenerPorId($id);

        // Si cambia el número de serie, verificar que no exista otro con ese número
        if ($dto->numeroSerie !== $componente->getNumeroSerie()->getValor()) {
            $existente = $this->componenteRepository->buscarPorNumeroSerie($dto->numeroSerie);
            if ($existente && $existente->getId() !== $id) {
                throw new ValidationException(
                    "El número de serie '{$dto->numeroSerie}' ya está registrado en otro componente"
                );
            }
        }

        // Actualizar datos (solo los campos permitidos)
        $datosActualizar = [
            'marca' => $dto->marca,
            'modelo' => $dto->modelo,
            'capacidad_btu' => $dto->capacidadBTU,
            'tipo_refrigerante' => $dto->tipoRefrigerante,
            'consumo_electrico' => $dto->consumoElectrico,
            'fecha_fabricacion' => $dto->fechaFabricacion,
        ];

        $componente->actualizarDatos($datosActualizar);
        
        // Guardar cambios
        return $this->componenteRepository->guardar($componente);
    }
}