<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Mantenimiento;

use Hvac\Core\Domain\Entities\ReporteMantenimiento;
use Hvac\Core\Domain\Repositories\ReporteRepositoryInterface;
use Hvac\Core\Domain\Repositories\SistemaRepositoryInterface;
use Hvac\Core\Domain\Repositories\TecnicoRepositoryInterface;
use Hvac\Core\Application\DTOs\ReporteDTO;
use Hvac\Shared\Exceptions\ValidationException;
use Hvac\Shared\Exceptions\NotFoundException;

final class RegistrarReporteUseCase
{
    public function __construct(
        private ReporteRepositoryInterface $reporteRepo,
        private SistemaRepositoryInterface $sistemaRepo,
        private TecnicoRepositoryInterface $tecnicoRepo
    ) {}

    public function execute(ReporteDTO $dto): ReporteMantenimiento
    {
        // Obtener entidades relacionadas
        $sistema = $this->sistemaRepo->obtenerPorId($dto->sistemaId);
        $tecnico = $this->tecnicoRepo->obtenerPorId($dto->tecnicoId);

        // Crear reporte
        $reporte = new ReporteMantenimiento([
            'sistema' => $sistema,
            'tecnico' => $tecnico,
            'tipo_mantenimiento' => $dto->tipoMantenimiento,
            'fecha_inicio' => $dto->fechaInicio ?? date('Y-m-d H:i:s'),
            'observaciones' => $dto->observaciones,
            'recomendaciones' => $dto->recomendaciones,
            'firma_digital' => $dto->firmaDigital,
            'proximo_mantenimiento' => $dto->proximoMantenimiento,
            'estado' => $dto->firmaDigital ? 'completado' : 'en_proceso'
        ]);

        // Agregar actividades, mediciones, etc. (transformar DTOs a entidades)
        foreach ($dto->actividades as $actData) {
            // Crear entidad Actividad y asignar
        }

        return $this->reporteRepo->guardar($reporte);
    }
}