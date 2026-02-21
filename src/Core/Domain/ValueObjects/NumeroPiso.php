<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class NumeroPiso
{
    private ?string $valor;

    public function __construct(?string $valor)
    {
        $this->validar($valor);
        $this->valor = $valor ? trim($valor) : null;
    }

    private function validar(?string $valor): void
    {
        if ($valor === null || $valor === '') {
            return;
        }
        // Puede ser negativo, entero positivo, o 'azotea'
        if ($valor === 'azotea') {
            return;
        }
        if (!preg_match('/^-?\d+$/', $valor)) {
            throw new ValidationException('El número de piso debe ser un entero o "azotea"');
        }
        $int = (int) $valor;
        if ($int < -10 || $int > 100) {
            throw new ValidationException('El número de piso está fuera de rango (-10 a 100)');
        }
    }

    public function getValor(): ?string { return $this->valor; }
    public function __toString(): string { return $this->valor ?? ''; }
}