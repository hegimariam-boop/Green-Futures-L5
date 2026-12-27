<?php

$host = '127.0.0.1';
$database = 'greenfutures';
$username = 'root';
$password = '';

try {
    $db = new PDO(
        "mysql:host=$host;dbname=$database;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $db->exec("
        CREATE TABLE IF NOT EXISTS visitors (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            visitor_number CHAR(8) NULL UNIQUE,
            first_name VARCHAR(100) NOT NULL,
            last_name VARCHAR(100) NOT NULL,
            email VARCHAR(254) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            failed_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
            locked_until DATETIME NULL
        )
    ");

    echo 'Setup complete. The visitors table is ready.';
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo 'Setup failed: ' . htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8');
}
