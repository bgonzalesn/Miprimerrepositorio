<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Hvac\Infrastructure\Persistence\Database;
use Dotenv\Dotenv;

// Cargar .env
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

echo "<h1>✅ Sistema HVAC - Verificación</h1>";

echo "<h2>1. Composer Autoload</h2>";
echo "✔️ Vendor cargado correctamente<br>";

echo "<h2>2. Variables de Entorno</h2>";
echo "APP_ENV: " . $_ENV['APP_ENV'] . "<br>";
echo "DB_HOST: " . $_ENV['DB_HOST'] . "<br>";
echo "APP_KEY: " . substr($_ENV['APP_KEY'], 0, 20) . "...<br>";

echo "<h2>3. Base de Datos</h2>";
try {
    Database::initialize([
        'host' => $_ENV['DB_HOST'],
        'port' => $_ENV['DB_PORT'],
        'database' => $_ENV['DB_DATABASE'],
        'username' => $_ENV['DB_USERNAME'],
        'password' => $_ENV['DB_PASSWORD'] ?? ''
    ]);
    
    $db = Database::getInstance();
    $stmt = $db->query("SELECT COUNT(*) as total FROM usuarios");
    $result = $stmt->fetch();
    
    echo "✔️ Conexión exitosa a MySQL<br>";
    echo "✔️ Usuarios en BD: " . $result['total'] . "<br>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

echo "<h2>4. Namespaces y Clases</h2>";

// Probar algunas clases clave
$classes = [
    'Hvac\Core\Domain\Entities\Sistema',
    'Hvac\Core\Domain\Entities\Componente',
    'Hvac\Core\Domain\Entities\ReporteMantenimiento',
    'Hvac\Core\Domain\Entities\Sede',
    'Hvac\Core\Domain\Entities\Tecnico',
    'Hvac\Core\Domain\Entities\Usuario',
];

foreach ($classes as $class) {
    if (class_exists($class)) {
        echo "✔️ {$class} - OK<br>";
    } else {
        echo "❌ {$class} - NO ENCONTRADA<br>";
    }
}