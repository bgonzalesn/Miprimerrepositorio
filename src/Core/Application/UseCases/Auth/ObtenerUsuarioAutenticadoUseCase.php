<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Auth;

use Hvac\Infrastructure\Security\SessionManager;
use Hvac\Shared\Exceptions\AuthenticationException;

final class ObtenerUsuarioAutenticadoUseCase
{
    public function __construct(
        private SessionManager $sessionManager
    ) {}

    public function execute(): array
    {
        $usuario = $this->sessionManager->getUsuarioAutenticado();
        
        if (!$usuario) {
            throw new AuthenticationException('No hay usuario autenticado');
        }

        return $usuario->toArrayPublic();
    }
}