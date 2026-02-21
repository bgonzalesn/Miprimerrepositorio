<?php
declare(strict_types=1);

require_once __DIR__ . '/../../vendor/autoload.php';

use Dotenv\Dotenv;
use Hvac\Infrastructure\Controllers\Api\ReporteApiController;
use Hvac\Infrastructure\Persistence\Database;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
$dotenv->load();

Database::initialize([
    'host' => $_ENV['DB_HOST'],
    'port' => $_ENV['DB_PORT'],
    'database' => $_ENV['DB_NAME'],
    'username' => $_ENV['DB_USER'],
    'password' => $_ENV['DB_PASS'],
    'charset' => $_ENV['DB_CHARSET']
]);

date_default_timezone_set($_ENV['APP_TIMEZONE'] ?? 'America/Lima');

$controller = new ReporteApiController();
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$parts = explode('/', trim($path, '/'));
$id = $parts[2] ?? null;
$action = $parts[3] ?? null;

if ($id && $action === 'pdf') {
    $controller->generarPDF((int) $id);
    exit;
}

switch ($method) {
    case 'POST': $controller->registrar(); break;
    case 'GET':
        if ($id) $controller->obtener((int) $id);
        else $controller->listar();
        break;
    case 'PUT':
        if ($id) $controller->actualizar((int) $id);
        else http_response_code(400);
        break;
    case 'DELETE':
        if ($id) $controller->eliminar((int) $id);
        else http_response_code(400);
        break;
    default: http_response_code(405);
}