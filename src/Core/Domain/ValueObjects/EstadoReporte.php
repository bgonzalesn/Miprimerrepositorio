<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class EstadoReporte
{
    public const PROGRAMADO = 'programado';
    public const EN_PROCESO = 'en_proceso';
    public const COMPLETADO = 'completado';
    public const CANCELADO = 'cancelado';

    private const VALORES = [
        self::PROGRAMADO,
        self::EN_PROCESO,
        self::COMPLETADO,
        self::CANCELADO
    ];

    private string $valor;

    public function __construct(string $valor)
    {
        if (!in_array($valor, self::VALORES, true)) {
            throw new ValidationException("Estado de reporte '$valor' no válido");
        }
        $this->valor = $valor;
    }

    public function getValor(): string
    {
        return $this->valor;
    }

    public function esCompletado(): bool
    {
        return $this->valor === self::COMPLETADO;
    }

    public function esCancelado(): bool
    {
        return $this->valor === self::CANCELADO;
    }

    public function __toString(): string
    {
        return $this->valor;
    }
}