<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class EmailAuth extends Email
{
    public function __construct(string $valor)
    {
        parent::__construct($valor);
        // Validación adicional para emails de sistema
        if (strlen($valor) > 100) {
            throw new ValidationException('El email no puede exceder 100 caracteres');
        }
    }
}