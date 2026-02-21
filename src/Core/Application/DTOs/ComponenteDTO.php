<?php
declare(strict_types=1);

namespace Hvac\Core\Application\DTOs;

use Hvac\Shared\Helpers\ValidatorHelper;

final class ComponenteDTO
{
    public function __construct(
        public readonly string $tipo,
        public readonly string $numeroSerie,
        public readonly ?string $marca,
        public readonly ?string $modelo,
        public readonly ?int $capacidadBTU,
        public readonly ?string $tipoRefrigerante,
        public readonly ?float $consumoElectrico,
        public readonly ?string $fechaFabricacion,
        public readonly string $estado = 'activo'
    ) {}

    public static function fromRequest(array $request): self
    {
        $validator = new ValidatorHelper();
        
        $validator->required($request, ['tipo', 'numero_serie']);
        $validator->sanitize($request);

        return new self(
            tipo: $request['tipo'],
            numeroSerie: $request['numero_serie'],
            marca: $request['marca'] ?? null,
            modelo: $request['modelo'] ?? null,
            capacidadBTU: isset($request['capacidad_btu']) ? (int) $request['capacidad_btu'] : null,
            tipoRefrigerante: $request['tipo_refrigerante'] ?? null,
            consumoElectrico: isset($request['consumo_electrico']) ? (float) $request['consumo_electrico'] : null,
            fechaFabricacion: $request['fecha_fabricacion'] ?? null,
            estado: $request['estado'] ?? 'activo'
        );
    }
}