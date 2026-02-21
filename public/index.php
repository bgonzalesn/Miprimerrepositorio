<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use Hvac\Infrastructure\Persistence\Database;

// ============================================
// CARGAR VARIABLES DE ENTORNO
// ============================================
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

// ============================================
// VALIDAR VARIABLES OBLIGATORIAS
// ============================================
$dotenv->required([
    'DB_HOST', 
    'DB_PORT', 
    'DB_DATABASE', 
    'DB_USERNAME'
])->notEmpty();

$dotenv->required('APP_KEY')->notEmpty();

if ($_ENV['APP_ENV'] === 'production') {
    $dotenv->required('JWT_SECRET')->notEmpty();
}

// ============================================
// CONFIGURAR ZONA HORARIA Y ERRORES
// ============================================
date_default_timezone_set($_ENV['APP_TIMEZONE'] ?? 'America/Lima');

if ($_ENV['APP_DEBUG'] === 'true') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// ============================================
// INICIALIZAR BASE DE DATOS
// ============================================
Database::initialize([
    'host' => $_ENV['DB_HOST'],
    'port' => $_ENV['DB_PORT'],
    'database' => $_ENV['DB_DATABASE'],
    'username' => $_ENV['DB_USERNAME'],
    'password' => $_ENV['DB_PASSWORD'] ?? '',
    'charset' => $_ENV['DB_CHARSET'] ?? 'utf8mb4'
]);

// ============================================
// PROBAR CONEXIÓN (OPCIONAL, QUITAR EN PRODUCCIÓN)
// ============================================
if ($_ENV['APP_DEBUG'] === 'true') {
    try {
        Database::getInstance()->query('SELECT 1');
    } catch (PDOException $e) {
        die('Error de conexión a la base de datos: ' . $e->getMessage());
    }
}

// ============================================
// INICIAR SESIÓN
// ============================================
if (session_status() === PHP_SESSION_NONE) {
    session_name('hvac_sid');
    session_start();
}

// ============================================
// RUTEO BÁSICO (PUEDES USAR UN ROUTER MÁS SOFISTICADO)
// ============================================
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Si es petición API, redirigir a los endpoints API
if (strpos($requestUri, '/api/') === 0) {
    $apiPath = __DIR__ . $requestUri;
    
    // Si el archivo existe, cargarlo
    if (file_exists($apiPath) && is_file($apiPath)) {
        return require $apiPath;
    }
    
    // Router básico para API
    $parts = explode('/', trim($requestUri, '/'));
    $endpoint = $parts[1] ?? '';
    
    $apiFile = __DIR__ . "/api/{$endpoint}.php";
    if (file_exists($apiFile)) {
        return require $apiFile;
    }
    
    http_response_code(404);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'API endpoint not found']);
    exit;
}

// ============================================
// RUTAS WEB
// ============================================
$webRoutes = [
    '/' => '/views/dashboard/index.php',
    '/login' => '/login.php',
    '/logout' => '/logout.php',
    '/dashboard' => '/views/dashboard/index.php',
    '/sistemas' => '/views/sistemas/listar.php',
    '/componentes' => '/views/componentes/listar.php',
    '/mantenimientos' => '/views/mantenimientos/listar.php',
    '/sedes' => '/views/sedes/listar.php',
    '/ubicaciones' => '/views/ubicaciones/listar.php',
    '/tecnicos' => '/views/tecnicos/listar.php',
    '/usuarios' => '/views/usuarios/listar.php',
];

// Router básico web
$path = parse_url($requestUri, PHP_URL_PATH);

if (isset($webRoutes[$path])) {
    $viewFile = __DIR__ . $webRoutes[$path];
    if (file_exists($viewFile)) {
        return require $viewFile;
    }
}

// Si es un archivo estático (CSS, JS, IMG), servirlo directamente
$staticExtensions = ['css', 'js', 'png', 'jpg', 'jpeg', 'gif', 'svg', 'ico', 'pdf'];
$extension = pathinfo($path, PATHINFO_EXTENSION);
if (in_array($extension, $staticExtensions)) {
    $staticFile = __DIR__ . $path;
    if (file_exists($staticFile)) {
        $mimeTypes = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'ico' => 'image/x-icon',
            'pdf' => 'application/pdf'
        ];
        header('Content-Type: ' . ($mimeTypes[$extension] ?? 'application/octet-stream'));
        readfile($staticFile);
        exit;
    }
}

// 404
http_response_code(404);
echo "<h1>404 - Página no encontrada</h1>";
exit;