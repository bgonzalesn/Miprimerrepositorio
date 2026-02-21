<?php
declare(strict_types=1);

namespace Hvac\Core\Application\DTOs;

use Hvac\Shared\Helpers\ValidatorHelper;
use Hvac\Shared\Exceptions\ValidationException;

final class CambioPasswordDTO
{
    public function __construct(
        public readonly int $usuarioId,
        public readonly string $passwordActual,
        public readonly string $passwordNuevo,
        public readonly string $passwordConfirmacion
    ) {}

    public static function fromRequest(array $request, int $usuarioId): self
    {
        $validator = new ValidatorHelper();
        $validator->required($request, ['password_actual', 'password_nuevo', 'password_confirmacion']);

        if ($request['password_nuevo'] !== $request['password_confirmacion']) {
            throw new ValidationException('Las contraseñas no coinciden');
        }

        if ($request['password_actual'] === $request['password_nuevo']) {
            throw new ValidationException('La nueva contraseña debe ser diferente a la actual');
        }

        return new self(
            usuarioId: $usuarioId,
            passwordActual: $request['password_actual'],
            passwordNuevo: $request['password_nuevo'],
            passwordConfirmacion: $request['password_confirmacion']
        );
    }
}