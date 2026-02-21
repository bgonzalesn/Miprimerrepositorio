<?php
declare(strict_types=1);

require_once __DIR__ . '/../../vendor/autoload.php';

use Dotenv\Dotenv;
use Hvac\Infrastructure\Controllers\Api\AuthApiController;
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

$controller = new AuthApiController();
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$parts = explode('/', trim($path, '/'));
$action = $parts[2] ?? null;

switch ($action) {
    case 'login':
        if ($method === 'POST') $controller->login();
        else http_response_code(405);
        break;
    case 'logout':
        if ($method === 'POST') $controller->logout();
        else http_response_code(405);
        break;
    case 'me':
        if ($method === 'GET') $controller->me();
        else http_response_code(405);
        break;
    case 'cambiar-password':
        if ($method === 'PUT') $controller->cambiarPassword();
        else http_response_code(405);
        break;
    default:
        http_response_code(404);
        echo json_encode(['error' => 'Endpoint no encontrado']);
}