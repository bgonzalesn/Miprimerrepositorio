<?php
declare(strict_types=1);

namespace Hvac\Infrastructure\Controllers;

use Hvac\Core\Application\UseCases\Auth\LoginUseCase;
use Hvac\Core\Application\UseCases\Auth\LogoutUseCase;
use Hvac\Core\Application\DTOs\LoginRequestDTO;
use Hvac\Infrastructure\Persistence\Repositories\UsuarioRepositoryMySQL;
use Hvac\Infrastructure\Security\SessionManager;
use Hvac\Shared\Exceptions\AuthenticationException;
use Hvac\Shared\Exceptions\ValidationException;

final class AuthController
{
    private LoginUseCase $loginUseCase;
    private LogoutUseCase $logoutUseCase;

    public function __construct()
    {
        $usuarioRepo = new UsuarioRepositoryMySQL();
        $sessionManager = new SessionManager();
        
        $this->loginUseCase = new LoginUseCase($usuarioRepo, $sessionManager);
        $this->logoutUseCase = new LogoutUseCase($sessionManager);
    }

    public function showLoginForm(): void
    {
        $redirect = $_GET['redirect'] ?? '/dashboard.php';
        include __DIR__ . '/../../../views/auth/login.php';
    }

    public function login(): void
    {
        try {
            $dto = LoginRequestDTO::fromRequest($_POST);
            $usuario = $this->loginUseCase->execute($dto);
            
            // Redirigir según rol
            $redirect = $this->getRedirectUrl($usuario['rol']);
            
            header("Location: {$redirect}");
            exit;
        } catch (AuthenticationException | ValidationException $e) {
            $_SESSION['login_error'] = $e->getMessage();
            header('Location: /login.php');
            exit;
        }
    }

    public function logout(): void
    {
        $this->logoutUseCase->execute();
        header('Location: /login.php');
        exit;
    }

    private function getRedirectUrl(string $rol): string
    {
        return match($rol) {
            'admin' => '/dashboard.php',
            'supervisor' => '/dashboard.php',
            'tecnico' => '/views/mantenimientos/listar.php',
            'cliente' => '/views/reportes/mis-equipos.php',
            default => '/dashboard.php'
        };
    }
}