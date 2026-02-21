<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class EstadoTecnico
{
    public const ACTIVO = 'activo';
    public const INACTIVO = 'inactivo';
    public const VACACIONES = 'vacaciones';
    public const LICENCIA = 'licencia';

    private const VALORES = [
        self::ACTIVO,
        self::INACTIVO,
        self::VACACIONES,
        self::LICENCIA
    ];

    private string $valor;

    public function __construct(string $valor)
    {
        if (!in_array($valor, self::VALORES, true)) {
            throw new ValidationException(
                sprintf('Estado "%s" no válido. Use: activo, inactivo, vacaciones, licencia', $valor)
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