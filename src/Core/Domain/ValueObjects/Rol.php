<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\ValueObjects;

use Hvac\Shared\Exceptions\ValidationException;

final class Rol
{
    public const ADMIN = 'admin';
    public const TECNICO = 'tecnico';
    public const SUPERVISOR = 'supervisor';
    public const CLIENTE = 'cliente';

    private const VALORES = [
        self::ADMIN,
        self::TECNICO,
        self::SUPERVISOR,
        self::CLIENTE
    ];

    private const PERMISOS = [
        self::ADMIN => [
            'sistema.*',
            'componente.*',
            'reporte.*',
            'sede.*',
            'ubicacion.*',
            'tecnico.*',
            'usuario.*',
            'dashboard.*'
        ],
        self::SUPERVISOR => [
            'sistema.ver',
            'sistema.listar',
            'componente.ver',
            'componente.listar',
            'reporte.*',
            'reporte.generar',
            'dashboard.ver',
            'tecnico.ver',
            'tecnico.listar'
        ],
        self::TECNICO => [
            'sistema.ver',
            'sistema.listar',
            'componente.ver',
            'componente.listar',
            'reporte.crear',
            'reporte.editar',
            'reporte.ver'
        ],
        self::CLIENTE => [
            'reporte.ver',
            'sistema.ver'
        ]
    ];

    private string $valor;

    public function __construct(string $valor)
    {
        if (!in_array($valor, self::VALORES, true)) {
            throw new ValidationException(
                sprintf('Rol "%s" no válido. Roles permitidos: %s', 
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

    public function tienePermiso(string $permiso): bool
    {
        $permisosRol = self::PERMISOS[$this->valor] ?? [];
        
        foreach ($permisosRol as $p) {
            if ($p === $permiso || $p === '*.') {
                return true;
            }
            if (str_ends_with($p, '.*')) {
                $modulo = substr($p, 0, -2);
                if (str_starts_with($permiso, $modulo . '.')) {
                    return true;
                }
            }
        }
        return false;
    }

    public function esAdmin(): bool
    {
        return $this->valor === self::ADMIN;
    }

    public function __toString(): string
    {
        return $this->valor;
    }
}