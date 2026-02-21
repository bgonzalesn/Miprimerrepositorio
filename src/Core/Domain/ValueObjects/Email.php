<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class Email
{
    private string $valor;

    public function __construct(string $valor)
    {
        $this->validar($valor);
        $this->valor = strtolower(trim($valor));
    }

    private function validar(string $valor): void
    {
        $valor = trim($valor);
        if (empty($valor)) {
            throw new ValidationException('El email es requerido');
        }
        if (!filter_var($valor, FILTER_VALIDATE_EMAIL)) {
            throw new ValidationException('El formato del email no es válido');
        }
        if (strlen($valor) > 100) {
            throw new ValidationException('El email no puede exceder 100 caracteres');
        }
    }

    public function getValor(): string
    {
        return $this->valor;
    }

    public function __toString(): string
    {
        return $this->valor;
    }
}