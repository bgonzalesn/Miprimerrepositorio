<?php
declare(strict_types=1);

namespace Hvac\Core\Application\DTOs;

use Hvac\Shared\Helpers\ValidatorHelper;

final class UsuarioDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?int $tecnicoId,
        public readonly string $email,
        public readonly ?string $password,
        public readonly string $rol,
        public readonly bool $activo
    ) {}

    public static function fromRequest(array $request): self
    {
        $validator = new ValidatorHelper();
        $validator->required($request, ['email', 'rol']);
        $validator->sanitize($request);

        return new self(
            id: isset($request['id']) ? (int) $request['id'] : null,
            tecnicoId: isset($request['tecnico_id']) ? (int) $request['tecnico_id'] : null,
            email: $request['email'],
            password: $request['password'] ?? null,
            rol: $request['rol'],
            activo: (bool) ($request['activo'] ?? true)
        );
    }
}