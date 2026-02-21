<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class CodigoReporte
{
    private string $valor;

    public function __construct(?string $valor = null)
    {
        if ($valor === null) {
            $this->valor = $this->generar();
        } else {
            $this->validar($valor);
            $this->valor = strtoupper(trim($valor));
        }
    }

    private function generar(): string
    {
        return 'MTTO-' . date('Y') . '-' . str_pad((string) rand(1, 9999), 4, '0', STR_PAD_LEFT);
    }

    private function validar(string $valor): void
    {
        if (!preg_match('/^MTTO-\d{4}-\d{4}$/', $valor)) {
            throw new ValidationException('Formato de código de reporte inválido');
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