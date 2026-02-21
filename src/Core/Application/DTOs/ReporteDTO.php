<?php
declare(strict_types=1);

namespace Hvac\Core\Application\DTOs;

use Hvac\Shared\Helpers\ValidatorHelper;

final class ReporteDTO
{
    public function __construct(
        public readonly int $sistemaId,
        public readonly int $tecnicoId,
        public readonly string $tipoMantenimiento,
        public readonly ?string $fechaInicio,
        public readonly ?string $observaciones,
        public readonly ?string $recomendaciones,
        public readonly ?string $firmaDigital,
        public readonly ?string $proximoMantenimiento,
        public readonly array $actividades = [],
        public readonly array $mediciones = [],
        public readonly array $repuestos = [],
        public readonly array $checklist = []
    ) {}

    public static function fromRequest(array $request): self
    {
        $validator = new ValidatorHelper();
        $validator->required($request, ['sistema_id', 'tecnico_id', 'tipo_mantenimiento']);

        return new self(
            sistemaId: (int) $request['sistema_id'],
            tecnicoId: (int) $request['tecnico_id'],
            tipoMantenimiento: $request['tipo_mantenimiento'],
            fechaInicio: $request['fecha_inicio'] ?? null,
            observaciones: $request['observaciones'] ?? null,
            recomendaciones: $request['recomendaciones'] ?? null,
            firmaDigital: $request['firma_digital'] ?? null,
            proximoMantenimiento: $request['proximo_mantenimiento'] ?? null,
            actividades: $request['actividades'] ?? [],
            mediciones: $request['mediciones'] ?? [],
            repuestos: $request['repuestos'] ?? [],
            checklist: $request['checklist'] ?? []
        );
    }
}