<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class FrecuenciaMantenimiento
{
    public const MENSUAL = 'mensual';
    public const BIMESTRAL = 'bimestral';
    public const TRIMESTRAL = 'trimestral';
    public const SEMESTRAL = 'semestral';

    private const VALORES = [
        self::MENSUAL,
        self::BIMESTRAL,
        self::TRIMESTRAL,
        self::SEMESTRAL
    ];

    private string $valor;

    public function __construct(string $valor)
    {
        if (!in_array($valor, self::VALORES, true)) {
            throw new ValidationException(
                sprintf('Frecuencia "%s" no válida. Permitidas: %s', 
                    $valor, implode(', ', self::VALORES))
            );
        }
        $this->valor = $valor;
    }

    public function getValor(): string { return $this->valor; }

    public function calcularProximaFecha(\DateTimeImmutable $desde): \DateTimeImmutable
    {
        return match($this->valor) {
            self::MENSUAL    => $desde->modify('+1 month'),
            self::BIMESTRAL  => $desde->modify('+2 months'),
            self::TRIMESTRAL => $desde->modify('+3 months'),
            self::SEMESTRAL  => $desde->modify('+6 months'),
        };
    }

    public function __toString(): string { return $this->valor; }
}