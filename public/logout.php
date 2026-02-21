<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Hvac\Infrastructure\Controllers\AuthController;

$controller = new AuthController();
$controller->logout();