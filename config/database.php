<?php

use Dotenv\Dotenv;

// Cargamos las variables de entorno desde la raíz
$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

try {
    // Configuración de la conexión mediante PDO
    $host = $_ENV['DB_HOST'];
    $dbname = $_ENV['DB_NAME'];
    $user = $_ENV['DB_USER'];
    $pass = $_ENV['DB_PASS'];

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Activa errores graves si falla un query
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Devuelve los datos como array asociativo
            PDO::ATTR_EMULATE_PREPARES => false, // Mayor seguridad contra SQL Injection
        ]
    );

    return $pdo;

} catch (PDOException $e) {
    // Si falla la conexión, frena la app y muestra el error
    die("Error de conexión a la base de datos: " . $e->getMessage());
}