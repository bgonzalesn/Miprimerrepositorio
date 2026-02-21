<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Auth;

use Hvac\Infrastructure\Security\SessionManager;
use Hvac\Shared\Exceptions\AuthorizationException;

final class VerificarPermisoUseCase
{
    public function __construct(
        private SessionManager $sessionManager
    ) {}

    public function execute(string $permiso): bool
    {
        $usuario = $this->sessionManager->getUsuarioAutenticado();
        
        if (!$usuario) {
            throw new AuthorizationException('No autenticado');
        }

        if (!$usuario->tienePermiso($permiso)) {
            throw new AuthorizationException("No tiene permiso para: {$permiso}");
        }

        return true;
    }

    public function verificarSinExcepcion(string $permiso): bool
    {
        try {
            return $this->execute($permiso);
        } catch (\Exception $e) {
            return false;
        }
    }
}