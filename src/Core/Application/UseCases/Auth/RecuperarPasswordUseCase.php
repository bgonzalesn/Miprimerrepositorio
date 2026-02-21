<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Auth;

use Hvac\Core\Domain\Repositories\UsuarioRepositoryInterface;
use Hvac\Shared\Exceptions\NotFoundException;
use Hvac\Shared\Exceptions\ValidationException;

final class RecuperarPasswordUseCase
{
    public function __construct(
        private UsuarioRepositoryInterface $usuarioRepository
    ) {}

    public function solicitarRecuperacion(string $email): string
    {
        $usuario = $this->usuarioRepository->buscarPorEmail($email);
        
        if (!$usuario) {
            // Por seguridad, no revelar si el email existe o no
            throw new NotFoundException('Si el email existe, recibirás instrucciones');
        }

        if (!$usuario->isActivo()) {
            throw new ValidationException('Usuario inactivo. Contacte al administrador');
        }

        $token = $usuario->generarTokenRecuperacion();
        $this->usuarioRepository->guardar($usuario);
        
        return $token;
    }

    public function restablecerPassword(string $token, string $nuevoPassword): void
    {
        $usuario = $this->usuarioRepository->buscarPorTokenRecuperacion($token);
        
        if (!$usuario) {
            throw new NotFoundException('Token inválido o expirado');
        }

        if (!$usuario->verificarTokenRecuperacion($token)) {
            throw new ValidationException('Token expirado o inválido');
        }

        $usuario->cambiarPassword($nuevoPassword);
        $this->usuarioRepository->guardar($usuario);
    }
}