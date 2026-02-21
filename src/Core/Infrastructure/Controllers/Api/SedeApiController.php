<?php
declare(strict_types=1);

namespace Hvac\Infrastructure\Controllers\Api;

use Hvac\Core\Application\UseCases\Sede\RegistrarSedeUseCase;
use Hvac\Core\Application\UseCases\Sede\ObtenerSedeUseCase;
use Hvac\Core\Application\UseCases\Sede\ListarSedesUseCase;
use Hvac\Core\Application\UseCases\Sede\ActualizarSedeUseCase;
use Hvac\Core\Application\UseCases\Sede\EliminarSedeUseCase;
use Hvac\Core\Application\DTOs\SedeDTO;
use Hvac\Infrastructure\Persistence\Repositories\SedeRepositoryMySQL;
use Hvac\Shared\Exceptions\ValidationException;
use Hvac\Shared\Exceptions\NotFoundException;

final class SedeApiController
{
    private RegistrarSedeUseCase $registrarUseCase;
    private ObtenerSedeUseCase $obtenerUseCase;
    private ListarSedesUseCase $listarUseCase;
    private ActualizarSedeUseCase $actualizarUseCase;
    private EliminarSedeUseCase $eliminarUseCase;

    public function __construct()
    {
        $repo = new SedeRepositoryMySQL();
        $this->registrarUseCase = new RegistrarSedeUseCase($repo);
        $this->obtenerUseCase = new ObtenerSedeUseCase($repo);
        $this->listarUseCase = new ListarSedesUseCase($repo);
        $this->actualizarUseCase = new ActualizarSedeUseCase($repo);
        $this->eliminarUseCase = new EliminarSedeUseCase($repo);
    }

    public function registrar(): void
    {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input) throw new ValidationException('Datos inválidos');
            $dto = SedeDTO::fromRequest($input);
            $sede = $this->registrarUseCase->execute($dto);
            $this->jsonResponse(['success' => true, 'message' => 'Sede registrada', 'data' => $sede->toArray()], 201);
        } catch (ValidationException $e) { $this->jsonResponse(['success' => false, 'message' => $e->getMessage()], 422); }
        catch (\Exception $e) { $this->jsonResponse(['success' => false, 'message' => 'Error interno'], 500); }
    }

    // ... otros métodos (obtener, listar, actualizar, eliminar)
    private function jsonResponse(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}