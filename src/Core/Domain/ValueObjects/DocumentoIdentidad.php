<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class DocumentoIdentidad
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
            throw new ValidationException('El documento de identidad es requerido');
        }
        if (strlen($valor) < 8 || strlen($valor) > 20) {
            throw new ValidationException('El documento debe tener entre 8 y 20 caracteres');
        }
        if (!preg_match('/^[A-Z0-9\-]+$/', $valor)) {
            throw new ValidationException('El documento solo puede contener letras mayúsculas, números y guiones');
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