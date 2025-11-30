<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// config.php - carga .env, inicia sesión y crea $pdo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// iniciar sesión si no existe
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// cargar env
require_once __DIR__ . '/env_loader.php';
load_env(__DIR__ . '/.env');

// datos de DB desde env
$host = getenv('DB_HOST') ?: '127.0.0.1';
$db   = getenv('DB_NAME') ?: 'gallery_app';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Exception $e) {
    // en desarrollo mostramos el error
    die("Error de conexión: " . $e->getMessage());
}

// helpers / auth
require_once __DIR__ . '/src/auth.php';
require_once __DIR__ . '/src/helpers.php';
