<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\Entities;

use Hvac\Core\Domain\ValueObjects\CodigoSistema;
use Hvac\Core\Domain\ValueObjects\CapacidadBTU;
use Hvac\Shared\Exceptions\ValidationException;
use DateTimeImmutable;

final class Sistema
{
    private ?int $id;
    private CodigoSistema $codigo;
    private string $nombre;
    private int $tipoSistemaId;
    private int $sedeId;
    private ?CapacidadBTU $capacidadTotal;
    private string $frecuenciaMantenimiento;
    private string $estado;
    private ?DateTimeImmutable $fechaInstalacion;
    private ?DateTimeImmutable $proximoMantenimiento;
    private DateTimeImmutable $createdAt;
    private array $componentes = [];

    private const FRECUENCIAS_PERMITIDAS = ['mensual', 'bimestral', 'trimestral', 'semestral'];
    private const ESTADOS_PERMITIDOS = ['activo', 'inactivo', 'mantenimiento', 'baja'];

    public function __construct(array $data)
    {
        $this->setId($data['id'] ?? null);
        $this->setCodigo($data['codigo'] ?? '');
        $this->setNombre($data['nombre'] ?? '');
        $this->setTipoSistemaId($data['tipo_sistema_id'] ?? 0);
        $this->setSedeId($data['sede_id'] ?? 0);
        $this->setCapacidadTotal($data['capacidad_total'] ?? null);
        $this->setFrecuenciaMantenimiento($data['frecuencia_mantenimiento'] ?? 'mensual');
        $this->setEstado($data['estado'] ?? 'activo');
        $this->setFechaInstalacion($data['fecha_instalacion'] ?? null);
        $this->setProximoMantenimiento($data['proximo_mantenimiento'] ?? null);
        $this->setCreatedAt($data['created_at'] ?? new DateTimeImmutable());
    }

    // Getters y Setters con validación
    private function setId(?int $id): void
    {
        $this->id = $id;
    }

    private function setCodigo(string $codigo): void
    {
        $this->codigo = new CodigoSistema($codigo);
    }

    private function setNombre(string $nombre): void
    {
        $nombre = trim($nombre);
        
        if (empty($nombre)) {
            throw new ValidationException('El nombre del sistema es requerido');
        }
        
        if (strlen($nombre) < 3) {
            throw new ValidationException('El nombre debe tener al menos 3 caracteres');
        }
        
        if (strlen($nombre) > 100) {
            throw new ValidationException('El nombre no puede exceder 100 caracteres');
        }
        
        $this->nombre = $nombre;
    }

    private function setTipoSistemaId(int $tipoSistemaId): void
    {
        if ($tipoSistemaId <= 0) {
            throw new ValidationException('El tipo de sistema es requerido');
        }
        
        $this->tipoSistemaId = $tipoSistemaId;
    }

    private function setSedeId(int $sedeId): void
    {
        if ($sedeId <= 0) {
            throw new ValidationException('La sede es requerida');
        }
        
        $this->sedeId = $sedeId;
    }

    private function setCapacidadTotal(?int $capacidadTotal): void
    {
        $this->capacidadTotal = $capacidadTotal ? new CapacidadBTU($capacidadTotal) : null;
    }

    private function setFrecuenciaMantenimiento(string $frecuencia): void
    {
        if (!in_array($frecuencia, self::FRECUENCIAS_PERMITIDAS)) {
            throw new ValidationException(
                sprintf('Frecuencia no válida. Permitidas: %s', 
                    implode(', ', self::FRECUENCIAS_PERMITIDAS))
            );
        }
        
        $this->frecuenciaMantenimiento = $frecuencia;
    }

    private function setEstado(string $estado): void
    {
        if (!in_array($estado, self::ESTADOS_PERMITIDOS)) {
            throw new ValidationException(
                sprintf('Estado no válido. Permitidos: %s', 
                    implode(', ', self::ESTADOS_PERMITIDOS))
            );
        }
        
        $this->estado = $estado;
    }

    private function setFechaInstalacion(?string $fecha): void
    {
        if ($fecha) {
            try {
                $this->fechaInstalacion = new DateTimeImmutable($fecha);
            } catch (\Exception $e) {
                throw new ValidationException('Formato de fecha de instalación inválido');
            }
        }
    }

    private function setProximoMantenimiento(?string $fecha): void
    {
        if ($fecha) {
            try {
                $this->proximoMantenimiento = new DateTimeImmutable($fecha);
            } catch (\Exception $e) {
                throw new ValidationException('Formato de fecha de próximo mantenimiento inválido');
            }
        }
    }

    private function setCreatedAt($createdAt): void
    {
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

    // Métodos de negocio
    public function asignarComponente(Componente $componente, array $config = []): void
    {
        // Validar reglas de negocio según tipo de sistema
        $this->validarAsignacionComponente($componente);
        
        $this->componentes[] = [
            'componente' => $componente,
            'capacidad_asignada' => $config['capacidad_asignada'] ?? null,
            'zona' => $config['zona'] ?? null,
            'fecha_asignacion' => new DateTimeImmutable()
        ];
    }

    private function validarAsignacionComponente(Componente $componente): void
    {
        $condensadores = $this->contarComponentesPorTipo('condensador', 'unidad_exterior', 'chiller');
        $evaporadores = $this->contarComponentesPorTipo('evaporador', 'unidad_interior', 'fan_coil');

        // Reglas según tipo de sistema
        switch ($this->tipoSistemaId) {
            case 1: // Split
                if ($componente->esCondensador() && $condensadores >= 1) {
                    throw new ValidationException('Split solo puede tener 1 condensador');
                }
                if ($componente->esEvaporador() && $evaporadores >= 1) {
                    throw new ValidationException('Split solo puede tener 1 evaporador');
                }
                break;
                
            case 2: // VRF
            case 3: // Multi-split
                if ($componente->esCondensador() && $condensadores >= 1) {
                    throw new ValidationException('VRF/Multi-split solo puede tener 1 unidad exterior');
                }
                break;
        }
    }

    private function contarComponentesPorTipo(string ...$tipos): int
    {
        return count(array_filter($this->componentes, function($item) use ($tipos) {
            return in_array($item['componente']->getTipo(), $tipos);
        }));
    }

    // Getters públicos
    public function getId(): ?int { return $this->id; }
    public function getCodigo(): CodigoSistema { return $this->codigo; }
    public function getNombre(): string { return $this->nombre; }
    public function getTipoSistemaId(): int { return $this->tipoSistemaId; }
    public function getSedeId(): int { return $this->sedeId; }
    public function getCapacidadTotal(): ?CapacidadBTU { return $this->capacidadTotal; }
    public function getFrecuenciaMantenimiento(): string { return $this->frecuenciaMantenimiento; }
    public function getEstado(): string { return $this->estado; }
    public function getFechaInstalacion(): ?DateTimeImmutable { return $this->fechaInstalacion; }
    public function getProximoMantenimiento(): ?DateTimeImmutable { return $this->proximoMantenimiento; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
    public function getComponentes(): array { return $this->componentes; }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'codigo' => $this->codigo->getValor(),
            'nombre' => $this->nombre,
            'tipo_sistema_id' => $this->tipoSistemaId,
            'sede_id' => $this->sedeId,
            'capacidad_total' => $this->capacidadTotal?->getValor(),
            'frecuencia_mantenimiento' => $this->frecuenciaMantenimiento,
            'estado' => $this->estado,
            'fecha_instalacion' => $this->fechaInstalacion?->format('Y-m-d'),
            'proximo_mantenimiento' => $this->proximoMantenimiento?->format('Y-m-d'),
            'created_at' => $this->createdAt->format('Y-m-d H:i:s')
        ];
    }
}