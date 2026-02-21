<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Tecnico;

use Hvac\Core\Domain\Entities\Tecnico;
use Hvac\Core\Domain\Repositories\TecnicoRepositoryInterface;
use Hvac\Core\Application\DTOs\TecnicoDTO;
use Hvac\Shared\Exceptions\ValidationException;

final class ActualizarTecnicoUseCase
{
    public function __construct(
        private TecnicoRepositoryInterface $tecnicoRepository
    ) {}

    public function execute(int $id, TecnicoDTO $dto): Tecnico
    {
        $tecnico = $this->tecnicoRepository->obtenerPorId($id);

        // Si cambia el email, verificar que no exista otro con ese email
        if ($dto->email !== $tecnico->getEmail()->getValor()) {
            $existente = $this->tecnicoRepository->buscarPorEmail($dto->email);
            if ($existente && $existente->getId() !== $id) {
                throw new ValidationException(
                    "El email '{$dto->email}' ya está registrado por otro técnico"
                );
            }
        }

        $tecnico->actualizarDatos([
            'nombre_completo' => $dto->nombreCompleto,
            'licencia' => $dto->licencia,
            'especialidad' => $dto->especialidad,
            'telefono' => $dto->telefono,
            'email' => $dto->email
        ]);

        if ($dto->estado !== $tecnico->getEstado()->getValor()) {
            $tecnico->cambiarEstado($dto->estado);
        }

        return $this->tecnicoRepository->guardar($tecnico);
    }
}