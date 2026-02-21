<?php
declare(strict_types=1);

require_once __DIR__ . '/../../vendor/autoload.php';

use Dotenv\Dotenv;
use Hvac\Infrastructure\Controllers\Api\ComponenteApiController;
use Hvac\Infrastructure\Persistence\Database;
use Hvac\Shared\Exceptions\DomainException;

// Cargar variables de entorno
$dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
$dotenv->load();

// Configurar base de datos
Database::initialize([
    'host' => $_ENV['DB_HOST'] ?? 'localhost',
    'port' => $_ENV['DB_PORT'] ?? '3306',
    'database' => $_ENV['DB_NAME'] ?? '',
    'username' => $_ENV['DB_USER'] ?? '',
    'password' => $_ENV['DB_PASS'] ?? '',
    'charset' => $_ENV['DB_CHARSET'] ?? 'utf8mb4'
]);

// Configurar zona horaria
date_default_timezone_set($_ENV['APP_TIMEZONE'] ?? 'America/Lima');

// Configurar manejo de errores
if ($_ENV['APP_DEBUG'] === 'true') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Enrutamiento
try {
    $controller = new ComponenteApiController();
    $method = $_SERVER['REQUEST_METHOD'];
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $pathParts = explode('/', trim($path, '/'));
    
    // Buscar ID en la URL (ej: /api/componentes/123)
    $id = null;
    if (isset($pathParts[2]) && is_numeric($pathParts[2])) {
        $id = (int) $pathParts[2];
    }

    switch ($method) {
        case 'POST':
            $controller->registrar();
            break;
            
        case 'GET':
            if ($id) {
                $controller->obtener($id);
            } else {
                $controller->listar();
            }
            break;
            
        case 'PUT':
            if ($id) {
                $controller->actualizar($id);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'ID requerido']);
            }
            break;
            
        case 'DELETE':
            if ($id) {
                $controller->eliminar($id);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'ID requerido']);
            }
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Método no permitido']);
    }
} catch (DomainException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} catch (\Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $_ENV['APP_DEBUG'] ? $e->getMessage() : 'Error interno del servidor'
    ]);
}