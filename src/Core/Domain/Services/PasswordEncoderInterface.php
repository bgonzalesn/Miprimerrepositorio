<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\Services;

interface PasswordEncoderInterface
{
    public function encode(string $plainPassword): string;
    public function verify(string $plainPassword, string $hash): bool;
}