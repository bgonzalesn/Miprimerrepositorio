<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\Entities;

use Hvac\Core\Domain\ValueObjects\EmailAuth;
use Hvac\Core\Domain\ValueObjects\PasswordHash;
use Hvac\Core\Domain\ValueObjects\Rol;
use Hvac\Shared\Exceptions\ValidationException;
use DateTimeImmutable;

final class Usuario
{
    private ?int $id;
    private ?int $tecnicoId;
    private EmailAuth $email;
    private PasswordHash $password;
    private Rol $rol;
    private bool $activo;
    private ?DateTimeImmutable $ultimoAcceso;
    private ?string $tokenRecuperacion;
    private ?DateTimeImmutable $tokenExpiracion;
    private DateTimeImmutable $createdAt;
    private ?DateTimeImmutable $updatedAt;

    public function __construct(array $data)
    {
        $this->setId($data['id'] ?? null);
        $this->setTecnicoId($data['tecnico_id'] ?? null);
        $this->setEmail($data['email'] ?? '');
        $this->setPassword($data['password'] ?? '');
        $this->setRol($data['rol'] ?? 'tecnico');
        $this->setActivo($data['activo'] ?? true);
        $this->setUltimoAcceso($data['ultimo_acceso'] ?? null);
        $this->setTokenRecuperacion($data['token_recuperacion'] ?? null);
        $this->setTokenExpiracion($data['token_expiracion'] ?? null);
        $this->setCreatedAt($data['created_at'] ?? new DateTimeImmutable());
        $this->setUpdatedAt($data['updated_at'] ?? null);
    }

    // --- Getters ---
    public function getId(): ?int { return $this->id; }
    public function getTecnicoId(): ?int { return $this->tecnicoId; }
    public function getEmail(): EmailAuth { return $this->email; }
    public function getPassword(): PasswordHash { return $this->password; }
    public function getRol(): Rol { return $this->rol; }
    public function isActivo(): bool { return $this->activo; }
    public function getUltimoAcceso(): ?DateTimeImmutable { return $this->ultimoAcceso; }
    public function getTokenRecuperacion(): ?string { return $this->tokenRecuperacion; }
    public function getTokenExpiracion(): ?DateTimeImmutable { return $this->tokenExpiracion; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): ?DateTimeImmutable { return $this->updatedAt; }

    // --- Setters privados con validación ---
    private function setId(?int $id): void { $this->id = $id; }

    private function setTecnicoId(?int $tecnicoId): void
    {
        $this->tecnicoId = $tecnicoId;
    }

    private function setEmail(string $email): void
    {
        $this->email = new EmailAuth($email);
    }

    private function setPassword(string $password): void
    {
        if ($this->isPasswordHash($password)) {
            $this->password = new PasswordHash($password);
        } else {
            $this->password = PasswordHash::fromPlainPassword($password);
        }
    }

    private function isPasswordHash(string $password): bool
    {
        return preg_match('/^\$2[ayb]\$[0-9]{2}\$[A-Za-z0-9\.\/]{53}$/', $password) === 1;
    }

    private function setRol(string $rol): void
    {
        $this->rol = new Rol($rol);
    }

    private function setActivo(bool $activo): void
    {
        $this->activo = $activo;
    }

    private function setUltimoAcceso($fecha): void
    {
        if ($fecha === null || $fecha === '') {
            $this->ultimoAcceso = null;
            return;
        }
        try {
            $this->ultimoAcceso = new DateTimeImmutable($fecha);
        } catch (\Exception $e) {
            $this->ultimoAcceso = null;
        }
    }

    private function setTokenRecuperacion(?string $token): void
    {
        $this->tokenRecuperacion = $token;
    }

    private function setTokenExpiracion($fecha): void
    {
        if ($fecha === null || $fecha === '') {
            $this->tokenExpiracion = null;
            return;
        }
        try {
            $this->tokenExpiracion = new DateTimeImmutable($fecha);
        } catch (\Exception $e) {
            $this->tokenExpiracion = null;
        }
    }

    private function setCreatedAt($createdAt): void
    {
        $this->createdAt = $createdAt instanceof DateTimeImmutable
            ? $createdAt
            : new DateTimeImmutable();
    }

    private function setUpdatedAt($updatedAt): void
    {
        if ($updatedAt === null) {
            $this->updatedAt = null;
            return;
        }
        if (is_string($updatedAt)) {
            try {
                $this->updatedAt = new DateTimeImmutable($updatedAt);
            } catch (\Exception $e) {
                $this->updatedAt = null;
            }
        } elseif ($updatedAt instanceof DateTimeImmutable) {
            $this->updatedAt = $updatedAt;
        } else {
            $this->updatedAt = null;
        }
    }

    // --- Métodos de negocio ---
    public function autenticar(string $passwordPlano): bool
    {
        if (!$this->activo) {
            return false;
        }
        return $this->password->verificar($passwordPlano);
    }

    public function cambiarPassword(string $nuevoPassword): void
    {
        $this->setPassword($nuevoPassword);
        $this->tokenRecuperacion = null;
        $this->tokenExpiracion = null;
        $this->updatedAt = new DateTimeImmutable();
    }

    public function generarTokenRecuperacion(int $expiracionHoras = 24): string
    {
        $token = bin2hex(random_bytes(32));
        $this->tokenRecuperacion = $token;
        $this->tokenExpiracion = new DateTimeImmutable("+{$expiracionHoras} hours");
        $this->updatedAt = new DateTimeImmutable();
        return $token;
    }

    public function verificarTokenRecuperacion(string $token): bool
    {
        if ($this->tokenRecuperacion !== $token) {
            return false;
        }
        if ($this->tokenExpiracion === null) {
            return false;
        }
        $ahora = new DateTimeImmutable();
        return $ahora < $this->tokenExpiracion;
    }

    public function registrarAcceso(): void
    {
        $this->ultimoAcceso = new DateTimeImmutable();
        $this->updatedAt = new DateTimeImmutable();
    }

    public function desactivar(): void
    {
        $this->activo = false;
        $this->updatedAt = new DateTimeImmutable();
    }

    public function activar(): void
    {
        $this->activo = true;
        $this->updatedAt = new DateTimeImmutable();
    }

    public function tienePermiso(string $permiso): bool
    {
        return $this->rol->tienePermiso($permiso);
    }

    public function asociarATecnico(int $tecnicoId): void
    {
        $this->tecnicoId = $tecnicoId;
        $this->updatedAt = new DateTimeImmutable();
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'tecnico_id' => $this->tecnicoId,
            'email' => $this->email->getValor(),
            'rol' => $this->rol->getValor(),
            'activo' => $this->activo,
            'ultimo_acceso' => $this->ultimoAcceso?->format('Y-m-d H:i:s'),
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt?->format('Y-m-d H:i:s')
        ];
    }

    public function toArrayPublic(): array
    {
        return [
            'id' => $this->id,
            'email' => $this->email->getValor(),
            'rol' => $this->rol->getValor(),
            'activo' => $this->activo,
            'ultimo_acceso' => $this->ultimoAcceso?->format('Y-m-d H:i:s')
        ];
    }
}