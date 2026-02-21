<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Auth;

use Hvac\Core\Domain\Repositories\UsuarioRepositoryInterface;
use Hvac\Core\Application\DTOs\CambioPasswordDTO;
use Hvac\Shared\Exceptions\AuthenticationException;
use Hvac\Shared\Exceptions\ValidationException;

final class CambiarPasswordUseCase
{
    public function __construct(
        private UsuarioRepositoryInterface $usuarioRepository
    ) {}

    public function execute(CambioPasswordDTO $dto): void
    {
        $usuario = $this->usuarioRepository->obtenerPorId($dto->usuarioId);

        // Verificar contraseña actual
        if (!$usuario->autenticar($dto->passwordActual)) {
            throw new AuthenticationException('Contraseña actual incorrecta');
        }

        // Cambiar contraseña
        $usuario->cambiarPassword($dto->passwordNuevo);
        
        $this->usuarioRepository->guardar($usuario);
    }
}