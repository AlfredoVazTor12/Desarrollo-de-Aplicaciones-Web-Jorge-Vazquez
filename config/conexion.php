<?php
$host = getenv('DB_HOST') ?: 'rezg2u.h.filess.io';
$port = getenv('DB_PORT') ?: '3306';
$db   = getenv('DB_NAME') ?: 'devtract_db_feelsickis';
$user = getenv('DB_USER') ?: 'devtract_db_feelsickis';
$pass = getenv('DB_PASS') !== false ? getenv('9829a3a8c4133c2ecaea83566da17f10e04d20b0') : '';

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . htmlspecialchars($e->getMessage()));
}
?>
