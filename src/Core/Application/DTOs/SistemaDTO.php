<?php
declare(strict_types=1);

namespace Hvac\Core\Application\DTOs;

use Hvac\Shared\Helpers\ValidatorHelper;

final class SistemaDTO
{
    public function __construct(
        public readonly string $codigo,
        public readonly string $nombre,
        public readonly int $tipoSistemaId,
        public readonly int $sedeId,
        public readonly ?int $capacidadTotal,
        public readonly string $frecuenciaMantenimiento,
        public readonly string $estado,
        public readonly ?string $fechaInstalacion,
        public readonly array $componentes = []
    ) {}

    public static function fromRequest(array $request): self
    {
        // Validar campos requeridos
        $validator = new ValidatorHelper();
        
        $validator->required($request, [
            'codigo', 'nombre', 'tipo_sistema_id', 'sede_id'
        ]);

        return new self(
            codigo: $validator->sanitize($request['codigo']),
            nombre: $validator->sanitize($request['nombre']),
            tipoSistemaId: (int) $request['tipo_sistema_id'],
            sedeId: (int) $request['sede_id'],
            capacidadTotal: isset($request['capacidad_total']) 
                ? (int) $request['capacidad_total'] 
                : null,
            frecuenciaMantenimiento: $request['frecuencia_mantenimiento'] ?? 'mensual',
            estado: $request['estado'] ?? 'activo',
            fechaInstalacion: $request['fecha_instalacion'] ?? null,
            componentes: $request['componentes'] ?? []
        );
    }
}