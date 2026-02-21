<?php
declare(strict_types=1);

namespace Hvac\Core\Application\DTOs;

use Hvac\Shared\Helpers\ValidatorHelper;

final class UbicacionDTO
{
    public function __construct(
        public readonly int $sedeId,
        public readonly string $tipoUbicacion,
        public readonly ?string $numeroPiso,
        public readonly ?string $descripcion
    ) {}

    public static function fromRequest(array $request): self
    {
        $validator = new ValidatorHelper();
        $validator->required($request, ['sede_id', 'tipo_ubicacion']);
        $validator->sanitize($request);

        return new self(
            sedeId: (int) $request['sede_id'],
            tipoUbicacion: $request['tipo_ubicacion'],
            numeroPiso: $request['numero_piso'] ?? null,
            descripcion: $request['descripcion'] ?? null
        );
    }
}