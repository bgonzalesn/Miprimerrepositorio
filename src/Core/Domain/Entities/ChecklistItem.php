<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\Entities;

use Hvac\Shared\Exceptions\ValidationException;
use DateTimeImmutable;

final class ChecklistItem
{
    private ?int $id;
    private int $reporteId;
    private string $item;
    private string $estado; // 'ok', 'revisar', 'reparar', 'no_aplica'
    private ?string $observacion;
    private int $orden;
    private DateTimeImmutable $createdAt;

    public const ESTADO_OK = 'ok';
    public const ESTADO_REVISAR = 'revisar';
    public const ESTADO_REPARAR = 'reparar';
    public const ESTADO_NO_APLICA = 'no_aplica';

    private const ESTADOS_VALIDOS = [
        self::ESTADO_OK,
        self::ESTADO_REVISAR,
        self::ESTADO_REPARAR,
        self::ESTADO_NO_APLICA
    ];

    public function __construct(array $data)
    {
        $this->setId($data['id'] ?? null);
        $this->setReporteId($data['reporte_id'] ?? 0);
        $this->setItem($data['item'] ?? '');
        $this->setEstado($data['estado'] ?? '');
        $this->setObservacion($data['observacion'] ?? null);
        $this->setOrden($data['orden'] ?? 0);
        $this->setCreatedAt($data['created_at'] ?? new DateTimeImmutable());
    }

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getReporteId(): int { return $this->reporteId; }
    public function getItem(): string { return $this->item; }
    public function getEstado(): string { return $this->estado; }
    public function getObservacion(): ?string { return $this->observacion; }
    public function getOrden(): int { return $this->orden; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }

    private function setId(?int $id): void { $this->id = $id; }
    private function setReporteId(int $id): void {
        if ($id <= 0) throw new ValidationException('Reporte ID inválido');
        $this->reporteId = $id;
    }
    private function setItem(string $item): void {
        $item = trim($item);
        if (empty($item)) throw new ValidationException('El item del checklist es requerido');
        if (strlen($item) > 255) throw new ValidationException('Item demasiado largo');
        $this->item = $item;
    }
    private function setEstado(string $estado): void {
        if (!in_array($estado, self::ESTADOS_VALIDOS, true)) {
            throw new ValidationException('Estado de checklist no válido');
        }
        $this->estado = $estado;
    }
    private function setObservacion(?string $obs): void {
        $this->observacion = $obs ? trim($obs) : null;
    }
    private function setOrden(int $orden): void {
        $this->orden = $orden;
    }
    private function setCreatedAt($createdAt): void {
        $this->createdAt = $createdAt instanceof DateTimeImmutable ? $createdAt : new DateTimeImmutable();
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'reporte_id' => $this->reporteId,
            'item' => $this->item,
            'estado' => $this->estado,
            'observacion' => $this->observacion,
            'orden' => $this->orden,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s')
        ];
    }
}