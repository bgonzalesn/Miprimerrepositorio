<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\Entities;

use Hvac\Core\Domain\ValueObjects\TipoUbicacion;
use Hvac\Core\Domain\ValueObjects\NumeroPiso;
use Hvac\Shared\Exceptions\ValidationException;
use DateTimeImmutable;

final class Ubicacion
{
    private ?int $id;
    private int $sedeId;
    private TipoUbicacion $tipoUbicacion;
    private ?NumeroPiso $numeroPiso;
    private ?string $descripcion;
    private DateTimeImmutable $createdAt;
    private ?DateTimeImmutable $updatedAt;

    public function __construct(array $data)
    {
        $this->setId($data['id'] ?? null);
        $this->setSedeId($data['sede_id'] ?? 0);
        $this->setTipoUbicacion($data['tipo_ubicacion'] ?? '');
        $this->setNumeroPiso($data['numero_piso'] ?? null);
        $this->setDescripcion($data['descripcion'] ?? null);
        $this->setCreatedAt($data['created_at'] ?? new DateTimeImmutable());
        $this->setUpdatedAt($data['updated_at'] ?? null);
    }

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getSedeId(): int { return $this->sedeId; }
    public function getTipoUbicacion(): TipoUbicacion { return $this->tipoUbicacion; }
    public function getNumeroPiso(): ?NumeroPiso { return $this->numeroPiso; }
    public function getDescripcion(): ?string { return $this->descripcion; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): ?DateTimeImmutable { return $this->updatedAt; }

    // Setters privados
    private function setId(?int $id): void { $this->id = $id; }
    private function setSedeId(int $sedeId): void {
        if ($sedeId <= 0) throw new ValidationException('Sede ID inválido');
        $this->sedeId = $sedeId;
    }
    private function setTipoUbicacion(string $tipo): void {
        $this->tipoUbicacion = new TipoUbicacion($tipo);
    }
    private function setNumeroPiso(?string $piso): void {
        $this->numeroPiso = new NumeroPiso($piso);
    }
    private function setDescripcion(?string $desc): void {
        $desc = $desc ? trim($desc) : null;
        if ($desc && strlen($desc) > 100) {
            throw new ValidationException('La descripción no puede exceder 100 caracteres');
        }
        $this->descripcion = $desc;
    }
    private function setCreatedAt($createdAt): void {
        $this->createdAt = $createdAt instanceof DateTimeImmutable ? $createdAt : new DateTimeImmutable();
    }
    private function setUpdatedAt($updatedAt): void {
        $this->updatedAt = $updatedAt ? new DateTimeImmutable($updatedAt) : null;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'sede_id' => $this->sedeId,
            'tipo_ubicacion' => $this->tipoUbicacion->getValor(),
            'numero_piso' => $this->numeroPiso?->getValor(),
            'descripcion' => $this->descripcion,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt?->format('Y-m-d H:i:s')
        ];
    }
}