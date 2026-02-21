<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Auth;

use Hvac\Core\Domain\Repositories\UsuarioRepositoryInterface;
use Hvac\Core\Application\DTOs\LoginRequestDTO;
use Hvac\Infrastructure\Security\SessionManager;
use Hvac\Shared\Exceptions\AuthenticationException;
use Hvac\Shared\Exceptions\ValidationException;

final class LoginUseCase
{
    public function __construct(
        private UsuarioRepositoryInterface $usuarioRepository,
        private SessionManager $sessionManager
    ) {}

    public function execute(LoginRequestDTO $dto): array
    {
        // Buscar usuario por email
        $usuario = $this->usuarioRepository->buscarPorEmail($dto->email);
        
        if (!$usuario) {
            throw new AuthenticationException('Credenciales inválidas');
        }

        // Verificar si está activo
        if (!$usuario->isActivo()) {
            throw new AuthenticationException('Usuario inactivo. Contacte al administrador');
        }

        // Autenticar
        if (!$usuario->autenticar($dto->password)) {
            throw new AuthenticationException('Credenciales inválidas');
        }

        // Registrar acceso
        $usuario->registrarAcceso();
        $this->usuarioRepository->actualizarUltimoAcceso($usuario->getId());
        $this->usuarioRepository->guardar($usuario);

        // Crear sesión
        $this->sessionManager->crearSesion($usuario, $dto->rememberMe);

        // Retornar datos públicos
        return $usuario->toArrayPublic();
    }
}