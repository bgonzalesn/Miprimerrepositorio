<?php
declare(strict_types=1);

namespace Hvac\Infrastructure\Controllers\Api;

use Hvac\Core\Application\UseCases\Tecnico\RegistrarTecnicoUseCase;
use Hvac\Core\Application\UseCases\Tecnico\ObtenerTecnicoUseCase;
use Hvac\Core\Application\UseCases\Tecnico\ListarTecnicosUseCase;
use Hvac\Core\Application\UseCases\Tecnico\ActualizarTecnicoUseCase;
use Hvac\Core\Application\UseCases\Tecnico\EliminarTecnicoUseCase;
use Hvac\Core\Application\UseCases\Tecnico\BuscarPorDocumentoUseCase;
use Hvac\Core\Application\UseCases\Tecnico\BuscarPorEspecialidadUseCase;
use Hvac\Core\Application\DTOs\TecnicoDTO;
use Hvac\Infrastructure\Persistence\Repositories\TecnicoRepositoryMySQL;
use Hvac\Shared\Exceptions\ValidationException;
use Hvac\Shared\Exceptions\NotFoundException;

final class TecnicoApiController
{
    private RegistrarTecnicoUseCase $registrarUseCase;
    private ObtenerTecnicoUseCase $obtenerUseCase;
    private ListarTecnicosUseCase $listarUseCase;
    private ActualizarTecnicoUseCase $actualizarUseCase;
    private EliminarTecnicoUseCase $eliminarUseCase;
    private BuscarPorDocumentoUseCase $buscarDocumentoUseCase;
    private BuscarPorEspecialidadUseCase $buscarEspecialidadUseCase;

    public function __construct()
    {
        $repository = new TecnicoRepositoryMySQL();
        $this->registrarUseCase = new RegistrarTecnicoUseCase($repository);
        $this->obtenerUseCase = new ObtenerTecnicoUseCase($repository);
        $this->listarUseCase = new ListarTecnicosUseCase($repository);
        $this->actualizarUseCase = new ActualizarTecnicoUseCase($repository);
        $this->eliminarUseCase = new EliminarTecnicoUseCase($repository);
        $this->buscarDocumentoUseCase = new BuscarPorDocumentoUseCase($repository);
        $this->buscarEspecialidadUseCase = new BuscarPorEspecialidadUseCase($repository);
    }

    public function registrar(): void
    {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input) {
                throw new ValidationException('Datos inválidos o formato incorrecto');
            }

            $dto = TecnicoDTO::fromRequest($input);
            $tecnico = $this->registrarUseCase->execute($dto);

            $this->jsonResponse([
                'success' => true,
                'message' => 'Técnico registrado exitosamente',
                'data' => $tecnico->toArray()
            ], 201);
        } catch (ValidationException $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        } catch (\Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $_ENV['APP_DEBUG'] ? $e->getMessage() : 'Error interno del servidor'
            ], 500);
        }
    }

    public function obtener(int $id): void
    {
        try {
            $tecnico = $this->obtenerUseCase->execute($id);
            $this->jsonResponse([
                'success' => true,
                'data' => $tecnico->toArray()
            ]);
        } catch (NotFoundException $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }

    public function listar(): void
    {
        try {
            $filtros = [
                'estado' => $_GET['estado'] ?? null,
                'especialidad' => $_GET['especialidad'] ?? null,
                'busqueda' => $_GET['busqueda'] ?? null
            ];

            $tecnicos = $this->listarUseCase->execute(array_filter($filtros));
            $total = $this->listarUseCase->contar(array_filter($filtros));

            $this->jsonResponse([
                'success' => true,
                'data' => array_map(fn($t) => $t->toArray(), $tecnicos),
                'total' => $total
            ]);
        } catch (\Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Error al listar técnicos'
            ], 500);
        }
    }

    public function actualizar(int $id): void
    {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input) {
                throw new ValidationException('Datos inválidos');
            }

            $dto = TecnicoDTO::fromRequest($input);
            $tecnico = $this->actualizarUseCase->execute($id, $dto);

            $this->jsonResponse([
                'success' => true,
                'message' => 'Técnico actualizado exitosamente',
                'data' => $tecnico->toArray()
            ]);
        } catch (NotFoundException $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        } catch (ValidationException $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function eliminar(int $id): void
    {
        try {
            $this->eliminarUseCase->execute($id);
            $this->jsonResponse([
                'success' => true,
                'message' => 'Técnico eliminado exitosamente'
            ]);
        } catch (NotFoundException $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }

    public function buscarPorDocumento(string $documento): void
    {
        try {
            $tecnico = $this->buscarDocumentoUseCase->execute($documento);
            $this->jsonResponse([
                'success' => true,
                'data' => $tecnico
            ]);
        } catch (NotFoundException $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }

    public function buscarPorEspecialidad(string $especialidad): void
    {
        try {
            $tecnicos = $this->buscarEspecialidadUseCase->execute($especialidad);
            $this->jsonResponse([
                'success' => true,
                'data' => $tecnicos,
                'total' => count($tecnicos)
            ]);
        } catch (\Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Error en la búsqueda'
            ], 500);
        }
    }

    private function jsonResponse(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
}