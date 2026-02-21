<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class NombreSede
{
    private string $valor;

    public function __construct(string $valor)
    {
        $this->validar($valor);
        $this->valor = trim($valor);
    }

    private function validar(string $valor): void
    {
        $valor = trim($valor);
        if (empty($valor)) {
            throw new ValidationException('El nombre de la sede es requerido');
        }
        if (strlen($valor) < 3) {
            throw new ValidationException('El nombre debe tener al menos 3 caracteres');
        }
        if (strlen($valor) > 100) {
            throw new ValidationException('El nombre no puede exceder 100 caracteres');
        }
    }

    public function getValor(): string { return $this->valor; }
    public function __toString(): string { return $this->valor; }
}