<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\Entities;

use Hvac\Core\Domain\ValueObjects\NombreSede;
use Hvac\Core\Domain\ValueObjects\Direccion;
use Hvac\Core\Domain\ValueObjects\Telefono;
use Hvac\Shared\Exceptions\ValidationException;
use DateTimeImmutable;

final class Sede
{
    private ?int $id;
    private NombreSede $nombreSede;
    private ?Direccion $direccion;
    private ?Telefono $telefono;
    private ?string $responsableNombre;
    private ?string $responsableCargo;
    private string $estado; // activa, inactiva
    private DateTimeImmutable $createdAt;
    private ?DateTimeImmutable $updatedAt;

    private const ESTADOS_PERMITIDOS = ['activa', 'inactiva'];

    public function __construct(array $data)
    {
        $this->setId($data['id'] ?? null);
        $this->setNombreSede($data['nombre_sede'] ?? '');
        $this->setDireccion($data['direccion'] ?? null);
        $this->setTelefono($data['telefono'] ?? null);
        $this->setResponsableNombre($data['responsable_nombre'] ?? null);
        $this->setResponsableCargo($data['responsable_cargo'] ?? null);
        $this->setEstado($data['estado'] ?? 'activa');
        $this->setCreatedAt($data['created_at'] ?? new DateTimeImmutable());
        $this->setUpdatedAt($data['updated_at'] ?? null);
    }

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getNombreSede(): NombreSede { return $this->nombreSede; }
    public function getDireccion(): ?Direccion { return $this->direccion; }
    public function getTelefono(): ?Telefono { return $this->telefono; }
    public function getResponsableNombre(): ?string { return $this->responsableNombre; }
    public function getResponsableCargo(): ?string { return $this->responsableCargo; }
    public function getEstado(): string { return $this->estado; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): ?DateTimeImmutable { return $this->updatedAt; }

    // Setters privados con validación
    private function setId(?int $id): void { $this->id = $id; }
    private function setNombreSede(string $nombre): void {
        $this->nombreSede = new NombreSede($nombre);
    }
    private function setDireccion(?string $dir): void {
        $this->direccion = new Direccion($dir);
    }
    private function setTelefono(?string $tel): void {
        $this->telefono = $tel ? new Telefono($tel) : null;
    }
    private function setResponsableNombre(?string $nombre): void {
        $nombre = $nombre ? trim($nombre) : null;
        if ($nombre && strlen($nombre) > 100) {
            throw new ValidationException('El nombre del responsable no puede exceder 100 caracteres');
        }
        $this->responsableNombre = $nombre;
    }
    private function setResponsableCargo(?string $cargo): void {
        $cargo = $cargo ? trim($cargo) : null;
        if ($cargo && strlen($cargo) > 50) {
            throw new ValidationException('El cargo no puede exceder 50 caracteres');
        }
        $this->responsableCargo = $cargo;
    }
    private function setEstado(string $estado): void {
        if (!in_array($estado, self::ESTADOS_PERMITIDOS, true)) {
            throw new ValidationException("Estado '$estado' no válido");
        }
        $this->estado = $estado;
    }
    private function setCreatedAt($createdAt): void {
        $this->createdAt = $createdAt instanceof DateTimeImmutable ? $createdAt : new DateTimeImmutable();
    }
    private function setUpdatedAt($updatedAt): void {
        $this->updatedAt = $updatedAt ? new DateTimeImmutable($updatedAt) : null;
    }

    // Métodos de negocio
    public function cambiarEstado(string $nuevoEstado): void {
        $this->setEstado($nuevoEstado);
        $this->updatedAt = new DateTimeImmutable();
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nombre_sede' => $this->nombreSede->getValor(),
            'direccion' => $this->direccion?->getValor(),
            'telefono' => $this->telefono?->getValor(),
            'responsable_nombre' => $this->responsableNombre,
            'responsable_cargo' => $this->responsableCargo,
            'estado' => $this->estado,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt?->format('Y-m-d H:i:s')
        ];
    }
}