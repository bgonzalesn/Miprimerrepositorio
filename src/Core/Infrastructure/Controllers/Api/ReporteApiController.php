<?php
declare(strict_types=1);

namespace Hvac\Infrastructure\Controllers\Api;

use Hvac\Core\Application\UseCases\Mantenimiento\RegistrarReporteUseCase;
use Hvac\Core\Application\UseCases\Mantenimiento\ObtenerReporteUseCase;
use Hvac\Core\Application\UseCases\Mantenimiento\ListarReportesUseCase;
use Hvac\Core\Application\UseCases\Mantenimiento\FinalizarReporteUseCase;
use Hvac\Core\Application\DTOs\ReporteDTO;
use Hvac\Infrastructure\Persistence\Repositories\ReporteRepositoryMySQL;
use Hvac\Infrastructure\Persistence\Repositories\SistemaRepositoryMySQL;
use Hvac\Infrastructure\Persistence\Repositories\TecnicoRepositoryMySQL;
use Hvac\Shared\Exceptions\ValidationException;
use Hvac\Shared\Exceptions\NotFoundException;

final class ReporteApiController
{
    public function registrar(): void
    {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            $dto = ReporteDTO::fromRequest($input);
            
            $useCase = new RegistrarReporteUseCase(
                new ReporteRepositoryMySQL(),
                new SistemaRepositoryMySQL(),
                new TecnicoRepositoryMySQL()
            );
            $reporte = $useCase->execute($dto);
            
            $this->jsonResponse(['success' => true, 'data' => $reporte->toArray()], 201);
        } catch (ValidationException $e) {
            $this->jsonResponse(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            $this->jsonResponse(['success' => false, 'message' => 'Error interno'], 500);
        }
    }

    // ... otros métodos (obtener, listar, finalizar)
}