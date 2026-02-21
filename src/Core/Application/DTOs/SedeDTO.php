<?php
declare(strict_types=1);

namespace Hvac\Core\Application\DTOs;

use Hvac\Shared\Helpers\ValidatorHelper;

final class SedeDTO
{
    public function __construct(
        public readonly string $nombreSede,
        public readonly ?string $direccion,
        public readonly ?string $telefono,
        public readonly ?string $responsableNombre,
        public readonly ?string $responsableCargo,
        public readonly string $estado = 'activa'
    ) {}

    public static function fromRequest(array $request): self
    {
        $validator = new ValidatorHelper();
        $validator->required($request, ['nombre_sede']);
        $validator->sanitize($request);

        return new self(
            nombreSede: $request['nombre_sede'],
            direccion: $request['direccion'] ?? null,
            telefono: $request['telefono'] ?? null,
            responsableNombre: $request['responsable_nombre'] ?? null,
            responsableCargo: $request['responsable_cargo'] ?? null,
            estado: $request['estado'] ?? 'activa'
        );
    }
}