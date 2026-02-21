<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\Entities;

use Hvac\Core\Domain\ValueObjects\CodigoReporte;
use Hvac\Core\Domain\ValueObjects\TipoMantenimiento;
use Hvac\Core\Domain\ValueObjects\EstadoReporte;
use Hvac\Shared\Exceptions\ValidationException;
use DateTimeImmutable;

final class ReporteMantenimiento
{
    private ?int $id;
    private CodigoReporte $codigo;
    private Sistema $sistema;
    private Tecnico $tecnico;
    private TipoMantenimiento $tipoMantenimiento;
    private ?DateTimeImmutable $fechaInicio;
    private ?DateTimeImmutable $fechaFin;
    private ?float $horasTrabajo;
    private ?string $observaciones;
    private ?string $recomendaciones;
    private ?string $firmaDigital;
    private EstadoReporte $estado;
    private ?DateTimeImmutable $proximoMantenimiento;
    private DateTimeImmutable $createdAt;
    private ?DateTimeImmutable $updatedAt;

    // Colecciones
    private array $actividades = [];
    private array $mediciones = [];
    private array $repuestos = [];
    private array $checklist = [];

    public function __construct(array $data)
    {
        $this->setId($data['id'] ?? null);
        $this->setCodigo($data['codigo'] ?? null);
        $this->setSistema($data['sistema'] ?? null);
        $this->setTecnico($data['tecnico'] ?? null);
        $this->setTipoMantenimiento($data['tipo_mantenimiento'] ?? '');
        $this->setFechaInicio($data['fecha_inicio'] ?? null);
        $this->setFechaFin($data['fecha_fin'] ?? null);
        $this->setHorasTrabajo($data['horas_trabajo'] ?? null);
        $this->setObservaciones($data['observaciones'] ?? null);
        $this->setRecomendaciones($data['recomendaciones'] ?? null);
        $this->setFirmaDigital($data['firma_digital'] ?? null);
        $this->setEstado($data['estado'] ?? 'programado');
        $this->setProximoMantenimiento($data['proximo_mantenimiento'] ?? null);
        $this->setCreatedAt($data['created_at'] ?? new DateTimeImmutable());
        $this->setUpdatedAt($data['updated_at'] ?? null);
    }

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getCodigo(): CodigoReporte { return $this->codigo; }
    public function getSistema(): Sistema { return $this->sistema; }
    public function getTecnico(): Tecnico { return $this->tecnico; }
    public function getTipoMantenimiento(): TipoMantenimiento { return $this->tipoMantenimiento; }
    public function getFechaInicio(): ?DateTimeImmutable { return $this->fechaInicio; }
    public function getFechaFin(): ?DateTimeImmutable { return $this->fechaFin; }
    public function getHorasTrabajo(): ?float { return $this->horasTrabajo; }
    public function getObservaciones(): ?string { return $this->observaciones; }
    public function getRecomendaciones(): ?string { return $this->recomendaciones; }
    public function getFirmaDigital(): ?string { return $this->firmaDigital; }
    public function getEstado(): EstadoReporte { return $this->estado; }
    public function getProximoMantenimiento(): ?DateTimeImmutable { return $this->proximoMantenimiento; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): ?DateTimeImmutable { return $this->updatedAt; }
    public function getActividades(): array { return $this->actividades; }
    public function getMediciones(): array { return $this->mediciones; }
    public function getRepuestos(): array { return $this->repuestos; }
    public function getChecklist(): array { return $this->checklist; }

    // Setters privados
    private function setId(?int $id): void { $this->id = $id; }

    private function setCodigo(?string $codigo): void
    {
        $this->codigo = new CodigoReporte($codigo);
    }

    private function setSistema($sistema): void
    {
        if (!$sistema instanceof Sistema) {
            throw new ValidationException('Se requiere una entidad Sistema');
        }
        $this->sistema = $sistema;
    }

    private function setTecnico($tecnico): void
    {
        if (!$tecnico instanceof Tecnico) {
            throw new ValidationException('Se requiere una entidad Tecnico');
        }
        $this->tecnico = $tecnico;
    }

    private function setTipoMantenimiento(string $tipo): void
    {
        $this->tipoMantenimiento = new TipoMantenimiento($tipo);
    }

    private function setFechaInicio($fecha): void
    {
        if ($fecha === null) {
            $this->fechaInicio = null;
            return;
        }
        try {
            $this->fechaInicio = $fecha instanceof DateTimeImmutable 
                ? $fecha 
                : new DateTimeImmutable($fecha);
        } catch (\Exception $e) {
            throw new ValidationException('Fecha de inicio inválida');
        }
    }

    private function setFechaFin($fecha): void
    {
        if ($fecha === null) {
            $this->fechaFin = null;
            return;
        }
        try {
            $this->fechaFin = $fecha instanceof DateTimeImmutable 
                ? $fecha 
                : new DateTimeImmutable($fecha);
        } catch (\Exception $e) {
            throw new ValidationException('Fecha de fin inválida');
        }
    }

    private function setHorasTrabajo(?float $horas): void
    {
        if ($horas !== null && $horas < 0) {
            throw new ValidationException('Las horas trabajadas no pueden ser negativas');
        }
        if ($horas !== null && $horas > 24) {
            throw new ValidationException('Las horas trabajadas por reporte no pueden exceder 24');
        }
        $this->horasTrabajo = $horas;
    }

    private function setObservaciones(?string $obs): void
    {
        $this->observaciones = $obs ? trim($obs) : null;
    }

    private function setRecomendaciones(?string $rec): void
    {
        $this->recomendaciones = $rec ? trim($rec) : null;
    }

    private function setFirmaDigital(?string $firma): void
    {
        $this->firmaDigital = $firma;
    }

    private function setEstado(string $estado): void
    {
        $this->estado = new EstadoReporte($estado);
    }

    private function setProximoMantenimiento($fecha): void
    {
        if ($fecha === null) {
            $this->proximoMantenimiento = null;
            return;
        }
        try {
            $this->proximoMantenimiento = $fecha instanceof DateTimeImmutable 
                ? $fecha 
                : new DateTimeImmutable($fecha);
        } catch (\Exception $e) {
            throw new ValidationException('Fecha de próximo mantenimiento inválida');
        }
    }

    private function setCreatedAt($fecha): void
    {
        if (is_string($fecha)) {
            try {
                $this->createdAt = new DateTimeImmutable($fecha);
            } catch (\Exception $e) {
                $this->createdAt = new DateTimeImmutable();
            }
        } elseif ($fecha instanceof DateTimeImmutable) {
            $this->createdAt = $fecha;
        } else {
            $this->createdAt = new DateTimeImmutable();
        }
    }

    private function setUpdatedAt($fecha): void
    {
        if ($fecha === null) {
            $this->updatedAt = null;
            return;
        }
        try {
            $this->updatedAt = $fecha instanceof DateTimeImmutable 
                ? $fecha 
                : new DateTimeImmutable($fecha);
        } catch (\Exception $e) {
            $this->updatedAt = null;
        }
    }

    // Métodos de negocio
    public function iniciar(): void
    {
        if (!$this->estado->esCompletado() && !$this->estado->esCancelado()) {
            $this->estado = new EstadoReporte(EstadoReporte::EN_PROCESO);
            $this->fechaInicio = new DateTimeImmutable();
        }
    }

    public function finalizar(string $firmaDigital, ?DateTimeImmutable $proximoMantenimiento = null): void
    {
        if ($this->estado->esCompletado()) {
            throw new ValidationException('El reporte ya está completado');
        }
        if ($this->estado->esCancelado()) {
            throw new ValidationException('No se puede finalizar un reporte cancelado');
        }

        $this->estado = new EstadoReporte(EstadoReporte::COMPLETADO);
        $this->fechaFin = new DateTimeImmutable();
        $this->firmaDigital = $firmaDigital;
        
        if ($this->fechaInicio && $this->fechaFin) {
            $interval = $this->fechaInicio->diff($this->fechaFin);
            $this->horasTrabajo = round($interval->h + ($interval->i / 60), 2);
        }

        if ($proximoMantenimiento) {
            $this->proximoMantenimiento = $proximoMantenimiento;
        } else {
            $this->calcularProximoMantenimiento();
        }
    }

    private function calcularProximoMantenimiento(): void
    {
        $frecuencia = $this->sistema->getFrecuenciaMantenimiento();
        $hoy = new DateTimeImmutable();
        
        $this->proximoMantenimiento = match ($frecuencia) {
            'mensual' => $hoy->modify('+1 month'),
            'bimestral' => $hoy->modify('+2 months'),
            'trimestral' => $hoy->modify('+3 months'),
            'semestral' => $hoy->modify('+6 months'),
            default => $hoy->modify('+3 months')
        };
    }

    public function cancelar(string $motivo): void
    {
        if ($this->estado->esCompletado()) {
            throw new ValidationException('No se puede cancelar un reporte completado');
        }
        $this->estado = new EstadoReporte(EstadoReporte::CANCELADO);
        $this->observaciones = ($this->observaciones ? $this->observaciones . "\n" : '') 
            . "CANCELADO: $motivo";
    }

    // Agregar colecciones
    public function agregarActividad(Actividad $actividad): void
    {
        $this->actividades[] = $actividad;
    }

    public function agregarMedicion(Medicion $medicion): void
    {
        $this->mediciones[] = $medicion;
    }

    public function agregarRepuesto(Repuesto $repuesto): void
    {
        $this->repuestos[] = $repuesto;
    }

    public function agregarChecklistItem(ChecklistItem $item): void
    {
        $this->checklist[] = $item;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'codigo' => $this->codigo->getValor(),
            'sistema' => $this->sistema->toArray(),
            'tecnico' => $this->tecnico->toArray(),
            'tipo_mantenimiento' => $this->tipoMantenimiento->getValor(),
            'fecha_inicio' => $this->fechaInicio?->format('Y-m-d H:i:s'),
            'fecha_fin' => $this->fechaFin?->format('Y-m-d H:i:s'),
            'horas_trabajo' => $this->horasTrabajo,
            'observaciones' => $this->observaciones,
            'recomendaciones' => $this->recomendaciones,
            'firma_digital' => $this->firmaDigital,
            'estado' => $this->estado->getValor(),
            'proximo_mantenimiento' => $this->proximoMantenimiento?->format('Y-m-d'),
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt?->format('Y-m-d H:i:s'),
            'actividades' => array_map(fn($a) => $a->toArray(), $this->actividades),
            'mediciones' => array_map(fn($m) => $m->toArray(), $this->mediciones),
            'repuestos' => array_map(fn($r) => $r->toArray(), $this->repuestos),
            'checklist' => array_map(fn($c) => $c->toArray(), $this->checklist),
        ];
    }
}