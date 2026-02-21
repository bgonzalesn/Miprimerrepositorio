<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class Telefono
{
    private ?string $valor;

    public function __construct(?string $valor)
    {
        if ($valor === null || trim($valor) === '') {
            $this->valor = null;
            return;
        }
        $this->validar($valor);
        $this->valor = trim($valor);
    }

    private function validar(string $valor): void
    {
        $valor = trim($valor);
        if (strlen($valor) < 7 || strlen($valor) > 20) {
            throw new ValidationException('El teléfono debe tener entre 7 y 20 caracteres');
        }
        if (!preg_match('/^[0-9\+\-\s]+$/', $valor)) {
            throw new ValidationException('El teléfono solo puede contener números, +, - y espacios');
        }
    }

    public function getValor(): ?string
    {
        return $this->valor;
    }

    public function __toString(): string
    {
        return $this->valor ?? '';
    }
}