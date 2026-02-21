<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class TipoComponente
{
    public const CONDENSADOR = 'condensador';
    public const EVAPORADOR = 'evaporador';
    public const UNIDAD_EXTERIOR = 'unidad_exterior';
    public const UNIDAD_INTERIOR = 'unidad_interior';
    public const CHILLER = 'chiller';
    public const FAN_COIL = 'fan_coil';
    public const TORRE_ENFRIAMIENTO = 'torre_enfriamiento';
    public const UNIDAD_PAQUETE = 'unidad_paquete';
    public const CONTROLADOR = 'controlador';
    public const COMPRESOR = 'compresor';

    private const VALORES = [
        self::CONDENSADOR,
        self::EVAPORADOR,
        self::UNIDAD_EXTERIOR,
        self::UNIDAD_INTERIOR,
        self::CHILLER,
        self::FAN_COIL,
        self::TORRE_ENFRIAMIENTO,
        self::UNIDAD_PAQUETE,
        self::CONTROLADOR,
        self::COMPRESOR,
    ];

    private string $valor;

    public function __construct(string $valor)
    {
        $this->validar($valor);
        $this->valor = $valor;
    }

    private function validar(string $valor): void
    {
        if (!in_array($valor, self::VALORES, true)) {
            throw new ValidationException(
                sprintf('Tipo de componente "%s" no válido. Valores permitidos: %s', 
                    $valor, 
                    implode(', ', self::VALORES)
                )
            );
        }
    }

    public function getValor(): string
    {
        return $this->valor;
    }

    public function esCondensador(): bool
    {
        return in_array($this->valor, [self::CONDENSADOR, self::UNIDAD_EXTERIOR]);
    }

    public function esEvaporador(): bool
    {
        return in_array($this->valor, [self::EVAPORADOR, self::UNIDAD_INTERIOR, self::FAN_COIL]);
    }

    public function esUnidadExterior(): bool
    {
        return in_array($this->valor, [self::CONDENSADOR, self::UNIDAD_EXTERIOR, self::CHILLER]);
    }

    public function __toString(): string
    {
        return $this->valor;
    }
}