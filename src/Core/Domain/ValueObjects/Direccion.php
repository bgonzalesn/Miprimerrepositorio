<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class Direccion
{
    private ?string $valor;

    public function __construct(?string $valor)
    {
        $this->validar($valor);
        $this->valor = $valor ? trim($valor) : null;
    }

    private function validar(?string $valor): void
    {
        if ($valor !== null && strlen($valor) > 255) {
            throw new ValidationException('La dirección no puede exceder 255 caracteres');
        }
    }

    public function getValor(): ?string { return $this->valor; }
    public function __toString(): string { return $this->valor ?? ''; }
}