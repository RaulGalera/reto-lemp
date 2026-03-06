<?php

$host = getenv("DB_HOST") ?: "mariadb";
$db   = getenv("DB_NAME") ?: "appdb";
$user = getenv("DB_USER") ?: "appuser";
$pass = getenv("DB_PASS") ?: "apppass";

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $pdo->exec("CREATE TABLE IF NOT EXISTS visitas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        mensaje VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("INSERT INTO visitas (mensaje) VALUES ('Hola LEMP en Docker desde Windows')");

    $stmt = $pdo->query("SELECT id, mensaje, created_at FROM visitas ORDER BY id DESC LIMIT 10");

    echo "<h1>LEMP OK en Windows</h1><ul>";
    foreach ($stmt as $row) {
        echo "<li>{$row['id']} - {$row['mensaje']} - {$row['created_at']}</li>";
    }
    echo "</ul>";

} catch (Exception $e) {
    echo "<h1>Error</h1>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}
