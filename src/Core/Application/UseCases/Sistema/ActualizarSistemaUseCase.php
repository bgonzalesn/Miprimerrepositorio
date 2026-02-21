<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Sistema;

use Hvac\Core\Domain\Entities\Sistema;
use Hvac\Core\Domain\Repositories\SistemaRepositoryInterface;
use Hvac\Core\Application\DTOs\SistemaDTO;
use Hvac\Shared\Exceptions\ValidationException;
use Hvac\Shared\Exceptions\NotFoundException;

final class ActualizarSistemaUseCase
{
    public function __construct(
        private SistemaRepositoryInterface $sistemaRepository
    ) {}

    public function execute(int $id, SistemaDTO $dto): Sistema
    {
        $sistema = $this->sistemaRepository->obtenerPorId($id);

        // Si cambia el código, verificar que no exista otro
        if ($dto->codigo !== $sistema->getCodigo()->getValor()) {
            $existente = $this->sistemaRepository->buscarPorCodigo($dto->codigo);
            if ($existente && $existente->getId() !== $id) {
                throw new ValidationException("El código '{$dto->codigo}' ya está en uso por otro sistema");
            }
        }

        // Actualizar datos (usamos reflexión o métodos públicos de actualización)
        // Por simplicidad, creamos un nuevo array y reemplazamos la entidad
        $data = $sistema->toArray();
        $data['codigo'] = $dto->codigo;
        $data['nombre'] = $dto->nombre;
        $data['tipo_sistema_id'] = $dto->tipoSistemaId;
        $data['sede_id'] = $dto->sedeId;
        $data['capacidad_total'] = $dto->capacidadTotal;
        $data['frecuencia_mantenimiento'] = $dto->frecuenciaMantenimiento;
        $data['estado'] = $dto->estado;
        $data['fecha_instalacion'] = $dto->fechaInstalacion;
        $data['proximo_mantenimiento'] = $dto->proximoMantenimiento;

        $sistemaActualizado = new Sistema($data);
        
        return $this->sistemaRepository->guardar($sistemaActualizado);
    }
}