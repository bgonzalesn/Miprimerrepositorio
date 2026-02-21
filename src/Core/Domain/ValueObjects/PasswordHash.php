<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class PasswordHash
{
    private string $hash;

    public function __construct(string $hash)
    {
        if (empty($hash)) {
            throw new ValidationException('El hash de contraseña no puede estar vacío');
        }
        $this->hash = $hash;
    }

    public static function fromPlainPassword(string $password, string $algoritmo = PASSWORD_BCRYPT): self
    {
        self::validarPasswordPlano($password);
        $hash = password_hash($password, $algoritmo);
        if ($hash === false) {
            throw new ValidationException('Error al generar el hash de la contraseña');
        }
        return new self($hash);
    }

    public function verificar(string $passwordPlano): bool
    {
        return password_verify($passwordPlano, $this->hash);
    }

    public function getValor(): string
    {
        return $this->hash;
    }

    private static function validarPasswordPlano(string $password): void
    {
        if (strlen($password) < 8) {
            throw new ValidationException('La contraseña debe tener al menos 8 caracteres');
        }
        if (!preg_match('/[A-Z]/', $password)) {
            throw new ValidationException('La contraseña debe contener al menos una mayúscula');
        }
        if (!preg_match('/[a-z]/', $password)) {
            throw new ValidationException('La contraseña debe contener al menos una minúscula');
        }
        if (!preg_match('/[0-9]/', $password)) {
            throw new ValidationException('La contraseña debe contener al menos un número');
        }
    }

    public function __toString(): string
    {
        return $this->hash;
    }
}