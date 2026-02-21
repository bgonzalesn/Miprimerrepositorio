<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class EstadoSistema
{
    public const ACTIVO = 'activo';
    public const INACTIVO = 'inactivo';
    public const MANTENIMIENTO = 'mantenimiento';
    public const BAJA = 'baja';

    private const VALORES = [
        self::ACTIVO,
        self::INACTIVO,
        self::MANTENIMIENTO,
        self::BAJA
    ];

    private string $valor;

    public function __construct(string $valor)
    {
        if (!in_array($valor, self::VALORES, true)) {
            throw new ValidationException(
                sprintf('Estado "%s" no válido. Permitidos: %s', 
                    $valor, 
                    implode(', ', self::VALORES)
                )
            );
        }
        $this->valor = $valor;
    }

    public function getValor(): string
    {
        return $this->valor;
    }

    public function esActivo(): bool
    {
        return $this->valor === self::ACTIVO;
    }

    public function __toString(): string
    {
        return $this->valor;
    }
}