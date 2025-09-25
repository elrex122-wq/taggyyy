<?php
$DB_HOST = '127.0.0.1:33006';
$DB_NAME = 'taggysql';
$DB_USER = 'root';
$DB_PASS = ''; // aquí pones tu contraseña

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS);
    echo "✅ Conexión exitosa a la base de datos!";
} catch (PDOException $e) {
    echo "❌ Error de conexión: " . $e->getMessage();
}