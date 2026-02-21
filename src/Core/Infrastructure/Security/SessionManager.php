<?php
declare(strict_types=1);

namespace Hvac\Infrastructure\Security;

use Hvac\Core\Domain\Entities\Usuario;
use Hvac\Infrastructure\Persistence\Repositories\UsuarioRepositoryMySQL;

final class SessionManager
{
    private const SESSION_KEY = 'hvac_auth';
    private const SESSION_USER_ID = 'user_id';
    private const SESSION_USER_DATA = 'user_data';
    private const SESSION_EXPIRY = 'expiry';

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function crearSesion(Usuario $usuario, bool $rememberMe = false): void
    {
        // Regenerar ID de sesión por seguridad
        session_regenerate_id(true);

        // Datos públicos del usuario
        $userData = $usuario->toArrayPublic();

        // Almacenar en sesión
        $_SESSION[self::SESSION_KEY] = [
            self::SESSION_USER_ID => $usuario->getId(),
            self::SESSION_USER_DATA => $userData,
            self::SESSION_EXPIRY => $rememberMe 
                ? time() + (30 * 24 * 60 * 60)  // 30 días
                : time() + (8 * 60 * 60)        // 8 horas
        ];

        // Cookie de "remember me" (opcional, manejo adicional)
        if ($rememberMe) {
            $this->setRememberMeCookie($usuario->getId());
        }
    }

    public function getUsuarioAutenticado(): ?Usuario
    {
        if (!isset($_SESSION[self::SESSION_KEY])) {
            // Intentar autenticar por cookie
            $this->autenticarPorCookie();
            
            if (!isset($_SESSION[self::SESSION_KEY])) {
                return null;
            }
        }

        $session = $_SESSION[self::SESSION_KEY];
        
        // Verificar expiración
        if ($session[self::SESSION_EXPIRY] < time()) {
            $this->destruirSesion();
            return null;
        }

        // Obtener usuario de BD para datos actualizados
        $usuarioRepo = new UsuarioRepositoryMySQL();
        $usuario = $usuarioRepo->buscarPorId($session[self::SESSION_USER_ID]);

        if (!$usuario || !$usuario->isActivo()) {
            $this->destruirSesion();
            return null;
        }

        // Actualizar datos en sesión (por si cambiaron)
        $_SESSION[self::SESSION_KEY][self::SESSION_USER_DATA] = $usuario->toArrayPublic();

        return $usuario;
    }

    public function destruirSesion(): void
    {
        // Limpiar sesión
        $_SESSION = [];
        
        // Eliminar cookie de sesión
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        // Eliminar cookie de remember me
        $this->clearRememberMeCookie();

        // Destruir sesión
        session_destroy();
    }

    private function setRememberMeCookie(int $userId): void
    {
        $token = bin2hex(random_bytes(32));
        $expiry = time() + (30 * 24 * 60 * 60);
        
        // Almacenar token en BD (requeriría tabla adicional)
        // Por simplicidad, usamos un hash del ID + secreto
        $hash = hash_hmac('sha256', (string) $userId, $_ENV['APP_KEY'] ?? 'secret');
        
        setcookie(
            'hvac_remember',
            base64_encode("{$userId}:{$hash}"),
            $expiry,
            '/',
            '',
            true,  // secure
            true   // httponly
        );
    }

    private function autenticarPorCookie(): void
    {
        if (!isset($_COOKIE['hvac_remember'])) {
            return;
        }

        $cookie = base64_decode($_COOKIE['hvac_remember']);
        if (!$cookie || !str_contains($cookie, ':')) {
            return;
        }

        [$userId, $hash] = explode(':', $cookie, 2);
        $userId = (int) $userId;
        
        $expectedHash = hash_hmac('sha256', (string) $userId, $_ENV['APP_KEY'] ?? 'secret');
        
        if (!hash_equals($expectedHash, $hash)) {
            return;
        }

        $usuarioRepo = new UsuarioRepositoryMySQL();
        $usuario = $usuarioRepo->buscarPorId($userId);

        if ($usuario && $usuario->isActivo()) {
            $this->crearSesion($usuario, true);
        }
    }

    private function clearRememberMeCookie(): void
    {
        if (isset($_COOKIE['hvac_remember'])) {
            setcookie('hvac_remember', '', time() - 3600, '/', '', true, true);
        }
    }
}