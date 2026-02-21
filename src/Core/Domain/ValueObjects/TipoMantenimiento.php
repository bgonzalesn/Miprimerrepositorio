<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class TipoMantenimiento
{
    public const PREVENTIVO = 'preventivo';
    public const CORRECTIVO = 'correctivo';
    public const EMERGENCIA = 'emergencia';
    public const DIAGNOSTICO = 'diagnostico';

    private const VALORES = [
        self::PREVENTIVO,
        self::CORRECTIVO,
        self::EMERGENCIA,
        self::DIAGNOSTICO
    ];

    private string $valor;

    public function __construct(string $valor)
    {
        if (!in_array($valor, self::VALORES, true)) {
            throw new ValidationException("Tipo de mantenimiento '$valor' no válido");
        }
        $this->valor = $valor;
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