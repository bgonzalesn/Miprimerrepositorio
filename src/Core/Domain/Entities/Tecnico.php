<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\Entities;

use Hvac\Core\Domain\ValueObjects\DocumentoIdentidad;
use Hvac\Core\Domain\ValueObjects\Email;
use Hvac\Core\Domain\ValueObjects\Telefono;
use Hvac\Core\Domain\ValueObjects\Licencia;
use Hvac\Core\Domain\ValueObjects\EstadoTecnico;
use Hvac\Shared\Exceptions\ValidationException;
use DateTimeImmutable;

final class Tecnico
{
    private ?int $id;
    private string $nombreCompleto;
    private DocumentoIdentidad $documentoIdentidad;
    private Licencia $licencia;
    private ?string $especialidad;
    private Telefono $telefono;
    private Email $email;
    private EstadoTecnico $estado;
    private DateTimeImmutable $createdAt;
    private ?DateTimeImmutable $updatedAt;

    public function __construct(array $data)
    {
        $this->setId($data['id'] ?? null);
        $this->setNombreCompleto($data['nombre_completo'] ?? '');
        $this->setDocumentoIdentidad($data['documento_identidad'] ?? '');
        $this->setLicencia($data['licencia'] ?? null);
        $this->setEspecialidad($data['especialidad'] ?? null);
        $this->setTelefono($data['telefono'] ?? null);
        $this->setEmail($data['email'] ?? '');
        $this->setEstado($data['estado'] ?? 'activo');
        $this->setCreatedAt($data['created_at'] ?? new DateTimeImmutable());
        $this->setUpdatedAt($data['updated_at'] ?? null);
    }

    // --- Getters ---
    public function getId(): ?int { return $this->id; }
    public function getNombreCompleto(): string { return $this->nombreCompleto; }
    public function getDocumentoIdentidad(): DocumentoIdentidad { return $this->documentoIdentidad; }
    public function getLicencia(): Licencia { return $this->licencia; }
    public function getEspecialidad(): ?string { return $this->especialidad; }
    public function getTelefono(): Telefono { return $this->telefono; }
    public function getEmail(): Email { return $this->email; }
    public function getEstado(): EstadoTecnico { return $this->estado; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): ?DateTimeImmutable { return $this->updatedAt; }

    // --- Setters privados con validación ---
    private function setId(?int $id): void { $this->id = $id; }

    private function setNombreCompleto(string $nombre): void
    {
        $nombre = trim($nombre);
        if (empty($nombre)) {
            throw new ValidationException('El nombre completo es requerido');
        }
        if (strlen($nombre) < 3) {
            throw new ValidationException('El nombre debe tener al menos 3 caracteres');
        }
        if (strlen($nombre) > 100) {
            throw new ValidationException('El nombre no puede exceder 100 caracteres');
        }
        if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $nombre)) {
            throw new ValidationException('El nombre solo puede contener letras y espacios');
        }
        $this->nombreCompleto = $nombre;
    }

    private function setDocumentoIdentidad(string $documento): void
    {
        $this->documentoIdentidad = new DocumentoIdentidad($documento);
    }

    private function setLicencia(?string $licencia): void
    {
        $this->licencia = new Licencia($licencia);
    }

    private function setEspecialidad(?string $especialidad): void
    {
        $especialidad = $especialidad ? trim($especialidad) : null;
        if ($especialidad !== null && strlen($especialidad) > 100) {
            throw new ValidationException('La especialidad no puede exceder 100 caracteres');
        }
        $this->especialidad = $especialidad;
    }

    private function setTelefono(?string $telefono): void
    {
        $this->telefono = new Telefono($telefono);
    }

    private function setEmail(string $email): void
    {
        $this->email = new Email($email);
    }

    private function setEstado(string $estado): void
    {
        $this->estado = new EstadoTecnico($estado);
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
    public function cambiarEstado(string $nuevoEstado): void
    {
        $this->setEstado($nuevoEstado);
        $this->updatedAt = new DateTimeImmutable();
    }

    public function actualizarDatos(array $datos): void
    {
        if (isset($datos['nombre_completo'])) {
            $this->setNombreCompleto($datos['nombre_completo']);
        }
        if (isset($datos['licencia'])) {
            $this->setLicencia($datos['licencia']);
        }
        if (isset($datos['especialidad'])) {
            $this->setEspecialidad($datos['especialidad']);
        }
        if (isset($datos['telefono'])) {
            $this->setTelefono($datos['telefono']);
        }
        if (isset($datos['email'])) {
            $this->setEmail($datos['email']);
        }
        // El documento de identidad NO se actualiza por ser único
        $this->updatedAt = new DateTimeImmutable();
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nombre_completo' => $this->nombreCompleto,
            'documento_identidad' => $this->documentoIdentidad->getValor(),
            'licencia' => $this->licencia->getValor(),
            'especialidad' => $this->especialidad,
            'telefono' => $this->telefono->getValor(),
            'email' => $this->email->getValor(),
            'estado' => $this->estado->getValor(),
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt?->format('Y-m-d H:i:s')
        ];
    }
}