<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\Entities;

use Hvac\Shared\Exceptions\ValidationException;
use DateTimeImmutable;

final class RepuestoMantenimiento
{
    private ?int $id;
    private int $reporteId;
    private ?int $actividadId;
    private ?string $codigoRepuesto;
    private string $descripcion;
    private float $cantidad;
    private string $unidad;
    private DateTimeImmutable $createdAt;

    public function __construct(array $data)
    {
        $this->setId($data['id'] ?? null);
        $this->setReporteId($data['reporte_id'] ?? 0);
        $this->setActividadId($data['actividad_id'] ?? null);
        $this->setCodigoRepuesto($data['codigo_repuesto'] ?? null);
        $this->setDescripcion($data['descripcion'] ?? '');
        $this->setCantidad($data['cantidad'] ?? 0);
        $this->setUnidad($data['unidad'] ?? 'unidad');
        $this->setCreatedAt($data['created_at'] ?? new DateTimeImmutable());
    }

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getReporteId(): int { return $this->reporteId; }
    public function getActividadId(): ?int { return $this->actividadId; }
    public function getCodigoRepuesto(): ?string { return $this->codigoRepuesto; }
    public function getDescripcion(): string { return $this->descripcion; }
    public function getCantidad(): float { return $this->cantidad; }
    public function getUnidad(): string { return $this->unidad; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }

    // Setters privados
    private function setId(?int $id): void { $this->id = $id; }
    private function setReporteId(int $id): void {
        if ($id <= 0) throw new ValidationException('Reporte ID inválido');
        $this->reporteId = $id;
    }
    private function setActividadId(?int $id): void {
        $this->actividadId = $id;
    }
    private function setCodigoRepuesto(?string $codigo): void {
        $codigo = $codigo ? trim($codigo) : null;
        if ($codigo && strlen($codigo) > 50) throw new ValidationException('Código de repuesto demasiado largo');
        $this->codigoRepuesto = $codigo;
    }
    private function setDescripcion(string $desc): void {
        $desc = trim($desc);
        if (empty($desc)) throw new ValidationException('La descripción del repuesto es requerida');
        if (strlen($desc) > 255) throw new ValidationException('Descripción demasiado larga');
        $this->descripcion = $desc;
    }
    private function setCantidad($cantidad): void {
        $cantidad = (float) $cantidad;
        if ($cantidad <= 0) throw new ValidationException('La cantidad debe ser mayor a cero');
        $this->cantidad = $cantidad;
    }
    private function setUnidad(string $unidad): void {
        $unidad = trim($unidad);
        if (empty($unidad)) throw new ValidationException('La unidad es requerida');
        if (strlen($unidad) > 20) throw new ValidationException('Unidad demasiado larga');
        $this->unidad = $unidad;
    }
    private function setCreatedAt($createdAt): void {
        // similar a los anteriores
        $this->createdAt = $createdAt instanceof DateTimeImmutable ? $createdAt : new DateTimeImmutable();
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'reporte_id' => $this->reporteId,
            'actividad_id' => $this->actividadId,
            'codigo_repuesto' => $this->codigoRepuesto,
            'descripcion' => $this->descripcion,
            'cantidad' => $this->cantidad,
            'unidad' => $this->unidad,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s')
        ];
    }
}