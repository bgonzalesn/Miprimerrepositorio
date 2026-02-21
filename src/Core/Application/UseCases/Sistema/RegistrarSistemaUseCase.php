<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Sistema;

use Hvac\Core\Domain\Entities\Sistema;
use Hvac\Core\Domain\Repositories\SistemaRepositoryInterface;
use Hvac\Core\Domain\Repositories\ComponenteRepositoryInterface;
use Hvac\Core\Application\DTOs\SistemaDTO;
use Hvac\Shared\Exceptions\ValidationException;
use Hvac\Shared\Exceptions\DomainException;

final class RegistrarSistemaUseCase
{
    public function __construct(
        private SistemaRepositoryInterface $sistemaRepository,
        private ComponenteRepositoryInterface $componenteRepository
    ) {}

    public function execute(SistemaDTO $dto): Sistema
    {
        // Validar negocio
        $this->validarCodigoUnico($dto->codigo);
        
        // Crear entidad
        $sistema = new Sistema([
            'codigo' => $dto->codigo,
            'nombre' => $dto->nombre,
            'tipo_sistema_id' => $dto->tipoSistemaId,
            'sede_id' => $dto->sedeId,
            'capacidad_total' => $dto->capacidadTotal,
            'frecuencia_mantenimiento' => $dto->frecuenciaMantenimiento,
            'estado' => $dto->estado,
            'fecha_instalacion' => $dto->fechaInstalacion
        ]);

        // Guardar
        $sistema = $this->sistemaRepository->guardar($sistema);

        // Asignar componentes si vienen en el DTO
        if (!empty($dto->componentes)) {
            foreach ($dto->componentes as $compData) {
                $componente = $this->componenteRepository->obtenerPorId($compData['id']);
                $sistema->asignarComponente(
                    $componente, 
                    [
                        'capacidad_asignada' => $compData['capacidad_asignada'] ?? null,
                        'zona' => $compData['zona'] ?? null
                    ]
                );
                // Aquí guardarías la relación en sistema_componentes
            }
        }

        return $sistema;
    }

    private function validarCodigoUnico(string $codigo): void
    {
        $existente = $this->sistemaRepository->buscarPorCodigo($codigo);
        
        if ($existente) {
            throw new ValidationException(
                "El código de sistema '{$codigo}' ya está registrado"
            );
        }
    }
}