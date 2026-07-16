<?php
// config.php - Configuración de conexión a la base de datos
session_start();

// ==== EDITAR ESTOS DATOS SEGÚN TU HOSTING ====
$DB_HOST = 'localhost';
$DB_NAME = 'remitos_db';
$DB_USER = 'root';
$DB_PASS = '';
// ==============================================

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Error de conexión a la base de datos. Revisá los datos en config.php. Detalle: ' . htmlspecialchars($e->getMessage()));
}
