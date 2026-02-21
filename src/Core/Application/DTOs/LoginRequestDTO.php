<?php
declare(strict_types=1);

namespace Hvac\Core\Application\DTOs;

use Hvac\Shared\Helpers\ValidatorHelper;

final class LoginRequestDTO
{
    public function __construct(
        public readonly string $email,
        public readonly string $password,
        public readonly bool $rememberMe
    ) {}

    public static function fromRequest(array $request): self
    {
        $validator = new ValidatorHelper();
        $validator->required($request, ['email', 'password']);

        return new self(
            email: $validator->sanitize($request['email']),
            password: $request['password'], // No sanitizar, mantener exacto
            rememberMe: (bool) ($request['remember_me'] ?? false)
        );
    }
}