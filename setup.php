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

    $db->exec("
    CREATE TABLE IF NOT EXISTS donations (

        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        visitor_id INT UNSIGNED NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        currency CHAR(3) NOT NULL,
        donation_type VARCHAR(20) NOT NULL,
        donation_date DATETIME NOT NULL
            DEFAULT CURRENT_TIMESTAMP,
        status VARCHAR(20) NOT NULL
            DEFAULT 'simulated',
        request_id CHAR(32) NOT NULL,
        UNIQUE (visitor_id, request_id),
        FOREIGN KEY (visitor_id)
            REFERENCES visitors(id)
            ON DELETE CASCADE

    ) ENGINE=InnoDB
");

    echo 'Setup complete. Visitors and donations tables are ready.';
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo 'Setup failed: ' . htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8');
}
