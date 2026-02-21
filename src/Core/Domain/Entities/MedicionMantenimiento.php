<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\Entities;

use Hvac\Shared\Exceptions\ValidationException;
use DateTimeImmutable;

final class MedicionMantenimiento
{
    private ?int $id;
    private int $reporteId;
    private string $tipoMedicion;
    private ?string $puntoMedicion;
    private ?float $valorAntes;
    private ?float $valorDespues;
    private string $unidad;
    private DateTimeImmutable $createdAt;

    public function __construct(array $data)
    {
        $this->setId($data['id'] ?? null);
        $this->setReporteId($data['reporte_id'] ?? 0);
        $this->setTipoMedicion($data['tipo_medicion'] ?? '');
        $this->setPuntoMedicion($data['punto_medicion'] ?? null);
        $this->setValorAntes($data['valor_antes'] ?? null);
        $this->setValorDespues($data['valor_despues'] ?? null);
        $this->setUnidad($data['unidad'] ?? '');
        $this->setCreatedAt($data['created_at'] ?? new DateTimeImmutable());
    }

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getReporteId(): int { return $this->reporteId; }
    public function getTipoMedicion(): string { return $this->tipoMedicion; }
    public function getPuntoMedicion(): ?string { return $this->puntoMedicion; }
    public function getValorAntes(): ?float { return $this->valorAntes; }
    public function getValorDespues(): ?float { return $this->valorDespues; }
    public function getUnidad(): string { return $this->unidad; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }

    // Setters privados con validación
    private function setId(?int $id): void { $this->id = $id; }
    private function setReporteId(int $reporteId): void {
        if ($reporteId <= 0) throw new ValidationException('Reporte ID inválido');
        $this->reporteId = $reporteId;
    }
    private function setTipoMedicion(string $tipo): void {
        $tipo = trim($tipo);
        if (empty($tipo)) throw new ValidationException('El tipo de medición es requerido');
        if (strlen($tipo) > 30) throw new ValidationException('Tipo de medición demasiado largo');
        $this->tipoMedicion = $tipo;
    }
    private function setPuntoMedicion(?string $punto): void {
        if ($punto !== null && strlen($punto) > 100) {
            throw new ValidationException('Punto de medición demasiado largo');
        }
        $this->puntoMedicion = $punto ? trim($punto) : null;
    }
    private function setValorAntes($valor): void {
        $this->valorAntes = $valor !== null && $valor !== '' ? (float) $valor : null;
    }
    private function setValorDespues($valor): void {
        $this->valorDespues = $valor !== null && $valor !== '' ? (float) $valor : null;
    }
    private function setUnidad(string $unidad): void {
        $unidad = trim($unidad);
        if (empty($unidad)) throw new ValidationException('La unidad es requerida');
        if (strlen($unidad) > 20) throw new ValidationException('Unidad demasiado larga');
        $this->unidad = $unidad;
    }
    private function setCreatedAt($createdAt): void {
        if (is_string($createdAt)) {
            try {
                $this->createdAt = new DateTimeImmutable($createdAt);
            } catch (\Exception $e) {
                $this->createdAt = new DateTimeImmutable();
            }
        } elseif ($createdAt instanceof DateTimeImmutable) {
            $this->createdAt = $createdAt;
        } else {
            $this->createdAt = new DateTimeImmutable();
        }
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'reporte_id' => $this->reporteId,
            'tipo_medicion' => $this->tipoMedicion,
            'punto_medicion' => $this->puntoMedicion,
            'valor_antes' => $this->valorAntes,
            'valor_despues' => $this->valorDespues,
            'unidad' => $this->unidad,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s')
        ];
    }
}