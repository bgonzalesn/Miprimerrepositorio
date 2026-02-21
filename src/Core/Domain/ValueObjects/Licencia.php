<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class Licencia
{
    private ?string $valor;

    public function __construct(?string $valor)
    {
        if ($valor === null || trim($valor) === '') {
            $this->valor = null;
            return;
        }
        $this->validar($valor);
        $this->valor = strtoupper(trim($valor));
    }

    private function validar(string $valor): void
    {
        $valor = trim($valor);
        if (strlen($valor) < 4 || strlen($valor) > 50) {
            throw new ValidationException('La licencia debe tener entre 4 y 50 caracteres');
        }
        if (!preg_match('/^[A-Z0-9\-\.]+$/', $valor)) {
            throw new ValidationException('La licencia solo puede contener letras mayúsculas, números, guiones y puntos');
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