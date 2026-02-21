<?php
declare(strict_types=1);

namespace Hvac\Infrastructure\Middleware;

use Hvac\Infrastructure\Security\SessionManager;
use Hvac\Shared\Exceptions\AuthenticationException;

final class AuthMiddleware
{
    private SessionManager $sessionManager;

    public function __construct()
    {
        $this->sessionManager = new SessionManager();
    }

    public function handle(): bool
    {
        $usuario = $this->sessionManager->getUsuarioAutenticado();
        
        if (!$usuario) {
            if ($this->isApiRequest()) {
                $this->jsonError('No autenticado', 401);
            } else {
                $this->redirectToLogin();
            }
            return false;
        }

        return true;
    }

    private function isApiRequest(): bool
    {
        return strpos($_SERVER['REQUEST_URI'] ?? '', '/api/') === 0;
    }

    private function redirectToLogin(): void
    {
        header('Location: /login.php?redirect=' . urlencode($_SERVER['REQUEST_URI'] ?? ''));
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