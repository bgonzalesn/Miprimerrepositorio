<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class EstadoSede
{
    public const ACTIVA = 'activa';
    public const INACTIVA = 'inactiva';

    private const VALORES = [self::ACTIVA, self::INACTIVA];

    private string $valor;

    public function __construct(string $valor)
    {
        if (!in_array($valor, self::VALORES, true)) {
            throw new ValidationException("Estado de sede no válido. Permitidos: " . implode(', ', self::VALORES));
        }
        $this->valor = $valor;
    }

    public function getValor(): string { return $this->valor; }
    public function esActiva(): bool { return $this->valor === self::ACTIVA; }
    public function __toString(): string { return $this->valor; }
}