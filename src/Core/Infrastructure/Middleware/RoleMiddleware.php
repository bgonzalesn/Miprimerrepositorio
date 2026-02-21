<?php
declare(strict_types=1);

namespace Hvac\Infrastructure\Middleware;

use Hvac\Infrastructure\Security\SessionManager;
use Hvac\Shared\Exceptions\AuthorizationException;

final class RoleMiddleware
{
    private SessionManager $sessionManager;

    public function __construct()
    {
        $this->sessionManager = new SessionManager();
    }

    /**
     * @param string|array $roles
     */
    public function handle($roles): bool
    {
        $usuario = $this->sessionManager->getUsuarioAutenticado();
        
        if (!$usuario) {
            throw new AuthorizationException('No autenticado');
        }

        $rolesPermitidos = is_array($roles) ? $roles : [$roles];
        
        if (!in_array($usuario->getRol()->getValor(), $rolesPermitidos)) {
            if ($this->isApiRequest()) {
                $this->jsonError('No autorizado', 403);
            } else {
                $this->redirectUnauthorized();
            }
            return false;
        }

        return true;
    }

    public function verificarPermiso(string $permiso): bool
    {
        $usuario = $this->sessionManager->getUsuarioAutenticado();
        
        if (!$usuario) {
            return false;
        }

        return $usuario->tienePermiso($permiso);
    }

    private function isApiRequest(): bool
    {
        return strpos($_SERVER['REQUEST_URI'] ?? '', '/api/') === 0;
    }

    private function redirectUnauthorized(): void
    {
        header('Location: /unauthorized.php');
        exit;
    }

    private function jsonError(string $message, int $code): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $message]);
        exit;
    }
}