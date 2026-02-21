<?php
declare(strict_types=1);

namespace Hvac\Infrastructure\Controllers\Api;

use Hvac\Core\Application\UseCases\Sistema\RegistrarSistemaUseCase;
use Hvac\Core\Application\UseCases\Sistema\ObtenerSistemaUseCase;
use Hvac\Core\Application\DTOs\SistemaDTO;
use Hvac\Infrastructure\Persistence\Repositories\SistemaRepositoryMySQL;
use Hvac\Infrastructure\Persistence\Repositories\ComponenteRepositoryMySQL;
use Hvac\Shared\Exceptions\ValidationException;
use Hvac\Shared\Exceptions\NotFoundException;

final class SistemaApiController
{
    private RegistrarSistemaUseCase $registrarUseCase;
    private ObtenerSistemaUseCase $obtenerUseCase;

    public function __construct()
    {
        $sistemaRepo = new SistemaRepositoryMySQL();
        $componenteRepo = new ComponenteRepositoryMySQL();
        
        $this->registrarUseCase = new RegistrarSistemaUseCase(
            $sistemaRepo, 
            $componenteRepo
        );
        $this->obtenerUseCase = new ObtenerSistemaUseCase($sistemaRepo);
    }

    public function registrar(): void
    {
        try {
            // Obtener JSON del cuerpo de la petición
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                throw new ValidationException('Datos inválidos o formato incorrecto');
            }

            // Crear DTO y ejecutar caso de uso
            $dto = SistemaDTO::fromRequest($input);
            $sistema = $this->registrarUseCase->execute($dto);

            // Respuesta exitosa
            $this->jsonResponse([
                'success' => true,
                'message' => 'Sistema registrado exitosamente',
                'data' => [
                    'id' => $sistema->getId(),
                    'codigo' => $sistema->getCodigo()->getValor(),
                    'nombre' => $sistema->getNombre()
                ]
            ], 201);

        } catch (ValidationException $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->getMessage()
            ], 422);
        } catch (NotFoundException $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        } catch (\Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Error interno del servidor',
                'debug' => $_ENV['APP_DEBUG'] ? $e->getMessage() : null
            ], 500);
        }
    }

    public function obtener(int $id): void
    {
        try {
            $sistema = $this->obtenerUseCase->execute($id);
            
            $this->jsonResponse([
                'success' => true,
                'data' => $sistema->toArray()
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
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}