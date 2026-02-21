<?php
declare(strict_types=1);

namespace Hvac\Infrastructure\Controllers\Api;

use Hvac\Core\Application\UseCases\Auth\LoginUseCase;
use Hvac\Core\Application\UseCases\Auth\LogoutUseCase;
use Hvac\Core\Application\UseCases\Auth\ObtenerUsuarioAutenticadoUseCase;
use Hvac\Core\Application\UseCases\Auth\CambiarPasswordUseCase;
use Hvac\Core\Application\DTOs\LoginRequestDTO;
use Hvac\Core\Application\DTOs\CambioPasswordDTO;
use Hvac\Infrastructure\Persistence\Repositories\UsuarioRepositoryMySQL;
use Hvac\Infrastructure\Security\SessionManager;
use Hvac\Infrastructure\Security\JwtService;
use Hvac\Shared\Exceptions\AuthenticationException;
use Hvac\Shared\Exceptions\ValidationException;
use Hvac\Shared\Exceptions\NotFoundException;

final class AuthApiController
{
    private LoginUseCase $loginUseCase;
    private LogoutUseCase $logoutUseCase;
    private ObtenerUsuarioAutenticadoUseCase $obtenerUsuarioUseCase;
    private CambiarPasswordUseCase $cambiarPasswordUseCase;
    private JwtService $jwtService;

    public function __construct()
    {
        $usuarioRepo = new UsuarioRepositoryMySQL();
        $sessionManager = new SessionManager();
        
        $this->loginUseCase = new LoginUseCase($usuarioRepo, $sessionManager);
        $this->logoutUseCase = new LogoutUseCase($sessionManager);
        $this->obtenerUsuarioUseCase = new ObtenerUsuarioAutenticadoUseCase($sessionManager);
        $this->cambiarPasswordUseCase = new CambiarPasswordUseCase($usuarioRepo);
        $this->jwtService = new JwtService();
    }

    public function login(): void
    {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input) {
                throw new ValidationException('Datos inválidos');
            }

            $dto = LoginRequestDTO::fromRequest($input);
            $usuario = $this->loginUseCase->execute($dto);
            
            // Generar token JWT para API
            $usuarioEntity = (new UsuarioRepositoryMySQL())->buscarPorEmail($dto->email);
            $token = $this->jwtService->generarToken($usuarioEntity);

            $this->jsonResponse([
                'success' => true,
                'message' => 'Login exitoso',
                'data' => [
                    'usuario' => $usuario,
                    'token' => $token
                ]
            ]);

        } catch (AuthenticationException | ValidationException $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 401);
        }
    }

    public function logout(): void
    {
        $this->logoutUseCase->execute();
        $this->jsonResponse([
            'success' => true,
            'message' => 'Sesión cerrada'
        ]);
    }

    public function me(): void
    {
        try {
            $usuario = $this->obtenerUsuarioUseCase->execute();
            $this->jsonResponse([
                'success' => true,
                'data' => $usuario
            ]);
        } catch (AuthenticationException $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 401);
        }
    }

    public function cambiarPassword(): void
    {
        try {
            $usuario = $this->obtenerUsuarioUseCase->execute();
            
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input) {
                throw new ValidationException('Datos inválidos');
            }

            $dto = CambioPasswordDTO::fromRequest($input, $usuario['id']);
            $this->cambiarPasswordUseCase->execute($dto);

            $this->jsonResponse([
                'success' => true,
                'message' => 'Contraseña actualizada exitosamente'
            ]);

        } catch (AuthenticationException $e) {
            $this->jsonResponse(['success' => false, 'message' => $e->getMessage()], 401);
        } catch (ValidationException | NotFoundException $e) {
            $this->jsonResponse(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    private function jsonResponse(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
}