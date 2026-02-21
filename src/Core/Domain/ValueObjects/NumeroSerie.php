<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class NumeroSerie
{
    private string $valor;

    public function __construct(string $valor)
    {
        $this->validar($valor);
        $this->valor = strtoupper(trim($valor));
    }

    private function validar(string $valor): void
    {
        $valor = trim($valor);
        if (empty($valor)) {
            throw new ValidationException('El número de serie es requerido');
        }
        if (strlen($valor) < 3 || strlen($valor) > 100) {
            throw new ValidationException('El número de serie debe tener entre 3 y 100 caracteres');
        }
        if (!preg_match('/^[a-zA-Z0-9\-_\.]+$/', $valor)) {
            throw new ValidationException('El número de serie solo puede contener letras, números, guiones, puntos y guiones bajos');
        }
    }

    public function getValor(): string
    {
        return $this->valor;
    }

    public function equals(NumeroSerie $otro): bool
    {
        return $this->valor === $otro->getValor();
    }

    public function __toString(): string
    {
        return $this->valor;
    }
}