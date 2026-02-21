<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class TipoUbicacion
{
    public const SOTANO = 'sotano';
    public const PISO = 'piso';
    public const AZOTEA = 'azotea';
    public const COCHERA = 'cochera';
    public const TECHO = 'techo';

    private const VALORES = [
        self::SOTANO,
        self::PISO,
        self::AZOTEA,
        self::COCHERA,
        self::TECHO
    ];

    private string $valor;

    public function __construct(string $valor)
    {
        if (!in_array($valor, self::VALORES, true)) {
            throw new ValidationException("Tipo de ubicación '$valor' no válido");
        }
        $this->valor = $valor;
    }

    public function getValor(): string { return $this->valor; }
    public function __toString(): string { return $this->valor; }
}