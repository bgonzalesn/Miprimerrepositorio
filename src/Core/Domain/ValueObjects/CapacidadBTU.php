<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class CapacidadBTU
{
    private int $valor;
    private const MINIMO = 6000;
    private const MAXIMO = 600000;

    public function __construct(int $valor)
    {
        $this->validar($valor);
        $this->valor = $valor;
    }

    private function validar(int $valor): void
    {
        if ($valor <= 0) {
            throw new ValidationException('La capacidad debe ser mayor a 0 BTU');
        }

        if ($valor < self::MINIMO) {
            throw new ValidationException(sprintf(
                'La capacidad mínima es %d BTU', 
                self::MINIMO
            ));
        }

        if ($valor > self::MAXIMO) {
            throw new ValidationException(sprintf(
                'La capacidad máxima es %d BTU', 
                self::MAXIMO
            ));
        }
    }

    public function getValor(): int
    {
        return $this->valor;
    }

    public function toToneladas(): float
    {
        return round($this->valor / 12000, 2);
    }

    public function toKilovatios(): float
    {
        return round($this->valor * 0.000293, 2);
    }

    public function equals(CapacidadBTU $otra): bool
    {
        return $this->valor === $otra->getValor();
    }

    public function __toString(): string
    {
        return $this->valor . ' BTU';
    }
}