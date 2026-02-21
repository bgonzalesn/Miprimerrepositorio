<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Tecnico;

use Hvac\Core\Domain\Entities\Tecnico;
use Hvac\Core\Domain\Repositories\TecnicoRepositoryInterface;
use Hvac\Core\Application\DTOs\TecnicoDTO;
use Hvac\Shared\Exceptions\ValidationException;

final class RegistrarTecnicoUseCase
{
    public function __construct(
        private TecnicoRepositoryInterface $tecnicoRepository
    ) {}

    public function execute(TecnicoDTO $dto): Tecnico
    {
        // Validar documento único
        $existente = $this->tecnicoRepository->buscarPorDocumento($dto->documentoIdentidad);
        if ($existente) {
            throw new ValidationException(
                "El documento '{$dto->documentoIdentidad}' ya está registrado"
            );
        }

        // Validar email único
        $existente = $this->tecnicoRepository->buscarPorEmail($dto->email);
        if ($existente) {
            throw new ValidationException(
                "El email '{$dto->email}' ya está registrado"
            );
        }

        $tecnico = new Tecnico([
            'nombre_completo' => $dto->nombreCompleto,
            'documento_identidad' => $dto->documentoIdentidad,
            'licencia' => $dto->licencia,
            'especialidad' => $dto->especialidad,
            'telefono' => $dto->telefono,
            'email' => $dto->email,
            'estado' => $dto->estado
        ]);

        return $this->tecnicoRepository->guardar($tecnico);
    }
}