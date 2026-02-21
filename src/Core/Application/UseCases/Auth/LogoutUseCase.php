<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Auth;

use Hvac\Infrastructure\Security\SessionManager;

final class LogoutUseCase
{
    public function __construct(
        private SessionManager $sessionManager
    ) {}

    public function execute(): void
    {
        $this->sessionManager->destruirSesion();
    }
}