<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\Entities;

use Hvac\Shared\Exceptions\ValidationException;
use DateTimeImmutable;

final class ActividadMantenimiento
{
    private ?int $id;
    private int $reporteId;
    private int $componenteId;
    private string $actividadRealizada;
    private ?string $estadoPreMantenimiento;
    private ?string $estadoPostMantenimiento;
    private ?array $medicionesAntes;   // JSON
    private ?array $medicionesDespues; // JSON
    private ?array $fotosAntes;        // Array de rutas
    private ?array $fotosDespues;      // Array de rutas
    private DateTimeImmutable $createdAt;

    public function __construct(array $data)
    {
        $this->setId($data['id'] ?? null);
        $this->setReporteId($data['reporte_id'] ?? 0);
        $this->setComponenteId($data['componente_id'] ?? 0);
        $this->setActividadRealizada($data['actividad_realizada'] ?? '');
        $this->setEstadoPreMantenimiento($data['estado_pre_mantenimiento'] ?? null);
        $this->setEstadoPostMantenimiento($data['estado_post_mantenimiento'] ?? null);
        $this->setMedicionesAntes($data['mediciones_antes'] ?? null);
        $this->setMedicionesDespues($data['mediciones_despues'] ?? null);
        $this->setFotosAntes($data['fotos_antes'] ?? null);
        $this->setFotosDespues($data['fotos_despues'] ?? null);
        $this->setCreatedAt($data['created_at'] ?? new DateTimeImmutable());
    }

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getReporteId(): int { return $this->reporteId; }
    public function getComponenteId(): int { return $this->componenteId; }
    public function getActividadRealizada(): string { return $this->actividadRealizada; }
    public function getEstadoPreMantenimiento(): ?string { return $this->estadoPreMantenimiento; }
    public function getEstadoPostMantenimiento(): ?string { return $this->estadoPostMantenimiento; }
    public function getMedicionesAntes(): ?array { return $this->medicionesAntes; }
    public function getMedicionesDespues(): ?array { return $this->medicionesDespues; }
    public function getFotosAntes(): ?array { return $this->fotosAntes; }
    public function getFotosDespues(): ?array { return $this->fotosDespues; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }

    // Setters privados
    private function setId(?int $id): void { $this->id = $id; }
    private function setReporteId(int $id): void {
        if ($id <= 0) throw new ValidationException('Reporte ID inválido');
        $this->reporteId = $id;
    }
    private function setComponenteId(int $id): void {
        if ($id <= 0) throw new ValidationException('Componente ID inválido');
        $this->componenteId = $id;
    }
    private function setActividadRealizada(string $act): void {
        $act = trim($act);
        if (empty($act)) throw new ValidationException('La actividad realizada es requerida');
        $this->actividadRealizada = $act;
    }
    private function setEstadoPreMantenimiento(?string $estado): void {
        $this->estadoPreMantenimiento = $estado ? trim($estado) : null;
    }
    private function setEstadoPostMantenimiento(?string $estado): void {
        $this->estadoPostMantenimiento = $estado ? trim($estado) : null;
    }
    private function setMedicionesAntes($mediciones): void {
        $this->medicionesAntes = $mediciones ? (is_string($mediciones) ? json_decode($mediciones, true) : $mediciones) : null;
    }
    private function setMedicionesDespues($mediciones): void {
        $this->medicionesDespues = $mediciones ? (is_string($mediciones) ? json_decode($mediciones, true) : $mediciones) : null;
    }
    private function setFotosAntes($fotos): void {
        $this->fotosAntes = $fotos ? (is_string($fotos) ? json_decode($fotos, true) : $fotos) : null;
    }
    private function setFotosDespues($fotos): void {
        $this->fotosDespues = $fotos ? (is_string($fotos) ? json_decode($fotos, true) : $fotos) : null;
    }
    private function setCreatedAt($createdAt): void {
        $this->createdAt = $createdAt instanceof DateTimeImmutable ? $createdAt : new DateTimeImmutable();
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'reporte_id' => $this->reporteId,
            'componente_id' => $this->componenteId,
            'actividad_realizada' => $this->actividadRealizada,
            'estado_pre_mantenimiento' => $this->estadoPreMantenimiento,
            'estado_post_mantenimiento' => $this->estadoPostMantenimiento,
            'mediciones_antes' => $this->medicionesAntes,
            'mediciones_despues' => $this->medicionesDespues,
            'fotos_antes' => $this->fotosAntes,
            'fotos_despues' => $this->fotosDespues,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s')
        ];
    }
}