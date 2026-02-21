<?php
declare(strict_types=1);

namespace Hvac\Core\Application\DTOs;

use Hvac\Shared\Helpers\ValidatorHelper;

final class TecnicoDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $nombreCompleto,
        public readonly string $documentoIdentidad,
        public readonly ?string $licencia,
        public readonly ?string $especialidad,
        public readonly ?string $telefono,
        public readonly string $email,
        public readonly string $estado
    ) {}

    public static function fromRequest(array $request): self
    {
        $validator = new ValidatorHelper();
        $validator->required($request, ['nombre_completo', 'documento_identidad', 'email']);
        $validator->sanitize($request);

        return new self(
            id: isset($request['id']) ? (int) $request['id'] : null,
            nombreCompleto: $request['nombre_completo'],
            documentoIdentidad: $request['documento_identidad'],
            licencia: $request['licencia'] ?? null,
            especialidad: $request['especialidad'] ?? null,
            telefono: $request['telefono'] ?? null,
            email: $request['email'],
            estado: $request['estado'] ?? 'activo'
        );
    }
}