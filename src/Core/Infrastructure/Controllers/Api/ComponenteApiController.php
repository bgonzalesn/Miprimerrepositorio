<?php
declare(strict_types=1);

namespace Hvac\Infrastructure\Controllers\Api;

use Hvac\Core\Application\UseCases\Componente\RegistrarComponenteUseCase;
use Hvac\Core\Application\UseCases\Componente\ObtenerComponenteUseCase;
use Hvac\Core\Application\UseCases\Componente\ListarComponentesUseCase;
use Hvac\Core\Application\UseCases\Componente\ActualizarComponenteUseCase;
use Hvac\Core\Application\UseCases\Componente\EliminarComponenteUseCase;
use Hvac\Core\Application\DTOs\ComponenteDTO;
use Hvac\Infrastructure\Persistence\Repositories\ComponenteRepositoryMySQL;
use Hvac\Shared\Exceptions\ValidationException;
use Hvac\Shared\Exceptions\NotFoundException;

final class ComponenteApiController
{
    private RegistrarComponenteUseCase $registrarUseCase;
    private ObtenerComponenteUseCase $obtenerUseCase;
    private ListarComponentesUseCase $listarUseCase;
    private ActualizarComponenteUseCase $actualizarUseCase;
    private EliminarComponenteUseCase $eliminarUseCase;

    public function __construct()
    {
        $repository = new ComponenteRepositoryMySQL();
        
        $this->registrarUseCase = new RegistrarComponenteUseCase($repository);
        $this->obtenerUseCase = new ObtenerComponenteUseCase($repository);
        $this->listarUseCase = new ListarComponentesUseCase($repository);
        $this->actualizarUseCase = new ActualizarComponenteUseCase($repository);
        $this->eliminarUseCase = new EliminarComponenteUseCase($repository);
    }

    /**
     * POST /api/componentes
     * Registrar nuevo componente
     */
    public function registrar(): void
    {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                throw new ValidationException('Datos inválidos o formato incorrecto');
            }

            $dto = ComponenteDTO::fromRequest($input);
            $componente = $this->registrarUseCase->execute($dto);

            $this->jsonResponse([
                'success' => true,
                'message' => 'Componente registrado exitosamente',
                'data' => $componente->toArray()
            ], 201);

        } catch (ValidationException $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->getMessage()
            ], 422);
        } catch (\Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $_ENV['APP_DEBUG'] ? $e->getMessage() : 'Error interno del servidor'
            ], 500);
        }
    }

    /**
     * GET /api/componentes/{id}
     * Obtener componente por ID
     */
    public function obtener(int $id): void
    {
        try {
            $componente = $this->obtenerUseCase->execute($id);
            
            $this->jsonResponse([
                'success' => true,
                'data' => $componente->toArray()
            ]);

        } catch (NotFoundException $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        } catch (\Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Error interno del servidor'
            ], 500);
        }
    }

    /**
     * GET /api/componentes
     * Listar componentes con filtros
     */
    public function listar(): void
    {
        try {
            $filtros = [
                'tipo' => $_GET['tipo'] ?? null,
                'estado' => $_GET['estado'] ?? null,
                'marca' => $_GET['marca'] ?? null,
                'busqueda' => $_GET['busqueda'] ?? null,
                'limit' => $_GET['limit'] ?? null
            ];

            $componentes = $this->listarUseCase->execute(array_filter($filtros));
            $total = $this->listarUseCase->contar(array_filter($filtros));

            $this->jsonResponse([
                'success' => true,
                'data' => array_map(fn($c) => $c->toArray(), $componentes),
                'total' => $total
            ]);

        } catch (\Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Error al listar componentes'
            ], 500);
        }
    }

    /**
     * PUT /api/componentes/{id}
     * Actualizar componente
     */
    public function actualizar(int $id): void
    {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                throw new ValidationException('Datos inválidos o formato incorrecto');
            }

            $dto = ComponenteDTO::fromRequest($input);
            $componente = $this->actualizarUseCase->execute($id, $dto);

            $this->jsonResponse([
                'success' => true,
                'message' => 'Componente actualizado exitosamente',
                'data' => $componente->toArray()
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
        } catch (\Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Error interno del servidor'
            ], 500);
        }
    }

    /**
     * DELETE /api/componentes/{id}
     * Eliminar componente (soft delete)
     */
    public function eliminar(int $id): void
    {
        try {
            $this->eliminarUseCase->execute($id);
            
            $this->jsonResponse([
                'success' => true,
                'message' => 'Componente eliminado exitosamente'
            ]);

        } catch (NotFoundException $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        } catch (\Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Error interno del servidor'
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