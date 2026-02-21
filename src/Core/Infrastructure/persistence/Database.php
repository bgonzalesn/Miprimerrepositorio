<?php
declare(strict_types=1);

namespace Hvac\Infrastructure\Persistence;

use PDO;
use PDOException;
use Hvac\Shared\Exceptions\DomainException;

final class Database
{
    private static ?PDO $instance = null;
    private static array $config = [];

    private function __construct() {}
    private function __clone() {}

    public static function initialize(array $config): void
    {
        self::$config = $config;
    }

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            try {
                $dsn = sprintf(
                    'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                    self::$config['host'] ?? 'localhost',
                    self::$config['port'] ?? '3306',
                    self::$config['database'] ?? '',
                    self::$config['charset'] ?? 'utf8mb4'
                );

                self::$instance = new PDO(
                    $dsn,
                    self::$config['username'] ?? '',
                    self::$config['password'] ?? '',
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci'
                    ]
                );
            } catch (PDOException $e) {
                throw new DomainException(
                    'Error de conexión a la base de datos: ' . $e->getMessage(),
                    $e->getCode()
                );
            }
        }

        return self::$instance;
    }

    public static function beginTransaction(): void
    {
        self::getInstance()->beginTransaction();
    }

    public static function commit(): void
    {
        self::getInstance()->commit();
    }

    public static function rollback(): void
    {
        self::getInstance()->rollBack();
    }

    public static function testConnection(): array
    {
        try {
            $pdo = self::getInstance();
            $pdo->query('SELECT 1');
            
            return [
                'success' => true,
                'message' => 'Conexión exitosa a la base de datos',
                'driver' => $pdo->getAttribute(PDO::ATTR_DRIVER_NAME),
                'version' => $pdo->getAttribute(PDO::ATTR_SERVER_VERSION)
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Error de conexión: ' . $e->getMessage()
            ];
        }
    }
}