<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Auth;

use Hvac\Core\Domain\Entities\Usuario;
use Hvac\Core\Domain\Repositories\UsuarioRepositoryInterface;
use Hvac\Core\Application\DTOs\UsuarioDTO;
use Hvac\Shared\Exceptions\ValidationException;

final class RegistrarUsuarioUseCase
{
    public function __construct(
        private UsuarioRepositoryInterface $usuarioRepository
    ) {}

    public function execute(UsuarioDTO $dto): Usuario
    {
        // Validar email único
        $existente = $this->usuarioRepository->buscarPorEmail($dto->email);
        if ($existente) {
            throw new ValidationException("El email '{$dto->email}' ya está registrado");
        }

        // Validar que se proporcione contraseña para nuevo usuario
        if ($dto->id === null && empty($dto->password)) {
            throw new ValidationException('La contraseña es requerida');
        }

        // Crear array de datos
        $data = [
            'email' => $dto->email,
            'rol' => $dto->rol,
            'activo' => $dto->activo
        ];

        if ($dto->tecnicoId) {
            $data['tecnico_id'] = $dto->tecnicoId;
        }

        if ($dto->password) {
            $data['password'] = $dto->password;
        }

        $usuario = new Usuario($data);
        
        return $this->usuarioRepository->guardar($usuario);
    }
}