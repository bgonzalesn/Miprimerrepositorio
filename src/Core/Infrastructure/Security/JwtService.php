<?php
declare(strict_types=1);

namespace Hvac\Infrastructure\Security;

use Hvac\Core\Domain\Entities\Usuario;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

final class JwtService
{
    private string $secretKey;
    private string $algorithm;

    public function __construct()
    {
        $this->secretKey = $_ENV['JWT_SECRET'] ?? 'your-secret-key-change-this';
        $this->algorithm = 'HS256';
    }

    public function generarToken(Usuario $usuario, int $expiration = 3600): string
    {
        $payload = [
            'iss' => 'hvac-system',
            'aud' => 'hvac-client',
            'iat' => time(),
            'nbf' => time(),
            'exp' => time() + $expiration,
            'sub' => (string) $usuario->getId(),
            'data' => [
                'id' => $usuario->getId(),
                'email' => $usuario->getEmail()->getValor(),
                'rol' => $usuario->getRol()->getValor()
            ]
        ];

        return JWT::encode($payload, $this->secretKey, $this->algorithm);
    }

    public function verificarToken(string $token): ?object
    {
        try {
            return JWT::decode($token, new Key($this->secretKey, $this->algorithm));
        } catch (\Exception $e) {
            return null;
        }
    }
}