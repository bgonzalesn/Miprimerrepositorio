<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class CodigoSistema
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
            throw new ValidationException('El código del sistema es requerido');
        }
        if (strlen($valor) < 3 || strlen($valor) > 50) {
            throw new ValidationException('El código debe tener entre 3 y 50 caracteres');
        }
        if (!preg_match('/^[A-Z0-9\-_]+$/', $valor)) {
            throw new ValidationException('El código solo puede contener letras mayúsculas, números, guiones y guiones bajos');
        }
    }

    public function getValor(): string { return $this->valor; }
    public function __toString(): string { return $this->valor; }
}