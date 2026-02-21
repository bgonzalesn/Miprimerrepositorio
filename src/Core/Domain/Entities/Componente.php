<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\Entities;

use Hvac\Core\Domain\ValueObjects\NumeroSerie;
use Hvac\Core\Domain\ValueObjects\TipoComponente;
use Hvac\Core\Domain\ValueObjects\CapacidadBTU;
use Hvac\Shared\Exceptions\ValidationException;
use DateTimeImmutable;

final class Componente
{
    private ?int $id;
    private TipoComponente $tipo;
    private NumeroSerie $numeroSerie;
    private ?string $marca;
    private ?string $modelo;
    private ?CapacidadBTU $capacidadBTU;
    private ?string $tipoRefrigerante;
    private ?float $consumoElectrico;
    private ?DateTimeImmutable $fechaFabricacion;
    private string $estado;
    private DateTimeImmutable $createdAt;
    private ?DateTimeImmutable $updatedAt;

    private const ESTADOS_PERMITIDOS = ['activo', 'inactivo', 'reemplazado', 'reparacion'];

    public function __construct(array $data)
    {
        $this->setId($data['id'] ?? null);
        $this->setTipo($data['tipo'] ?? '');
        $this->setNumeroSerie($data['numero_serie'] ?? '');
        $this->setMarca($data['marca'] ?? null);
        $this->setModelo($data['modelo'] ?? null);
        $this->setCapacidadBTU($data['capacidad_btu'] ?? null);
        $this->setTipoRefrigerante($data['tipo_refrigerante'] ?? null);
        $this->setConsumoElectrico($data['consumo_electrico'] ?? null);
        $this->setFechaFabricacion($data['fecha_fabricacion'] ?? null);
        $this->setEstado($data['estado'] ?? 'activo');
        $this->setCreatedAt($data['created_at'] ?? new DateTimeImmutable());
        $this->setUpdatedAt($data['updated_at'] ?? null);
    }

    // --- Getters públicos ---
    public function getId(): ?int { return $this->id; }
    public function getTipo(): TipoComponente { return $this->tipo; }
    public function getNumeroSerie(): NumeroSerie { return $this->numeroSerie; }
    public function getMarca(): ?string { return $this->marca; }
    public function getModelo(): ?string { return $this->modelo; }
    public function getCapacidadBTU(): ?CapacidadBTU { return $this->capacidadBTU; }
    public function getTipoRefrigerante(): ?string { return $this->tipoRefrigerante; }
    public function getConsumoElectrico(): ?float { return $this->consumoElectrico; }
    public function getFechaFabricacion(): ?DateTimeImmutable { return $this->fechaFabricacion; }
    public function getEstado(): string { return $this->estado; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): ?DateTimeImmutable { return $this->updatedAt; }

    // --- Setters privados con validación ---
    private function setId(?int $id): void
    {
        $this->id = $id;
    }

    private function setTipo(string $tipo): void
    {
        $this->tipo = new TipoComponente($tipo);
    }

    private function setNumeroSerie(string $numeroSerie): void
    {
        $this->numeroSerie = new NumeroSerie($numeroSerie);
    }

    private function setMarca(?string $marca): void
    {
        $marca = $marca ? trim($marca) : null;
        if ($marca !== null && strlen($marca) > 50) {
            throw new ValidationException('La marca no puede exceder 50 caracteres');
        }
        $this->marca = $marca;
    }

    private function setModelo(?string $modelo): void
    {
        $modelo = $modelo ? trim($modelo) : null;
        if ($modelo !== null && strlen($modelo) > 50) {
            throw new ValidationException('El modelo no puede exceder 50 caracteres');
        }
        $this->modelo = $modelo;
    }

    private function setCapacidadBTU($capacidad): void
    {
        if ($capacidad === null || $capacidad === '') {
            $this->capacidadBTU = null;
            return;
        }
        $this->capacidadBTU = new CapacidadBTU((int) $capacidad);
    }

    private function setTipoRefrigerante(?string $tipoRefrigerante): void
    {
        $tipoRefrigerante = $tipoRefrigerante ? trim($tipoRefrigerante) : null;
        if ($tipoRefrigerante !== null && strlen($tipoRefrigerante) > 30) {
            throw new ValidationException('El tipo de refrigerante no puede exceder 30 caracteres');
        }
        $this->tipoRefrigerante = $tipoRefrigerante;
    }

    private function setConsumoElectrico($consumo): void
    {
        if ($consumo === null || $consumo === '') {
            $this->consumoElectrico = null;
            return;
        }
        $valor = (float) $consumo;
        if ($valor < 0) {
            throw new ValidationException('El consumo eléctrico no puede ser negativo');
        }
        if ($valor > 1000) {
            throw new ValidationException('El consumo eléctrico parece excesivo (>1000 kW)');
        }
        $this->consumoElectrico = $valor;
    }

    private function setFechaFabricacion(?string $fecha): void
    {
        if ($fecha === null || $fecha === '') {
            $this->fechaFabricacion = null;
            return;
        }
        try {
            $this->fechaFabricacion = new DateTimeImmutable($fecha);
        } catch (\Exception $e) {
            throw new ValidationException('Formato de fecha de fabricación inválido');
        }
    }

    private function setEstado(string $estado): void
    {
        if (!in_array($estado, self::ESTADOS_PERMITIDOS, true)) {
            throw new ValidationException(
                sprintf('Estado "%s" no válido. Permitidos: %s', 
                    $estado, 
                    implode(', ', self::ESTADOS_PERMITIDOS)
                )
            );
        }
        $this->estado = $estado;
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
        if (isset($datos['marca'])) {
            $this->setMarca($datos['marca']);
        }
        if (isset($datos['modelo'])) {
            $this->setModelo($datos['modelo']);
        }
        if (isset($datos['capacidad_btu'])) {
            $this->setCapacidadBTU($datos['capacidad_btu']);
        }
        if (isset($datos['tipo_refrigerante'])) {
            $this->setTipoRefrigerante($datos['tipo_refrigerante']);
        }
        if (isset($datos['consumo_electrico'])) {
            $this->setConsumoElectrico($datos['consumo_electrico']);
        }
        if (isset($datos['fecha_fabricacion'])) {
            $this->setFechaFabricacion($datos['fecha_fabricacion']);
        }
        $this->updatedAt = new DateTimeImmutable();
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'tipo' => $this->tipo->getValor(),
            'numero_serie' => $this->numeroSerie->getValor(),
            'marca' => $this->marca,
            'modelo' => $this->modelo,
            'capacidad_btu' => $this->capacidadBTU?->getValor(),
            'capacidad_toneladas' => $this->capacidadBTU?->toToneladas(),
            'capacidad_kw' => $this->capacidadBTU?->toKilovatios(),
            'tipo_refrigerante' => $this->tipoRefrigerante,
            'consumo_electrico' => $this->consumoElectrico,
            'fecha_fabricacion' => $this->fechaFabricacion?->format('Y-m-d'),
            'estado' => $this->estado,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt?->format('Y-m-d H:i:s')
        ];
    }
}