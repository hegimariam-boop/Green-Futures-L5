<?php

$host = '127.0.0.1';
$database = 'greenfutures';
$username = 'root';
$dbPassword = '';


$db = new PDO(
        "mysql:host=$host;dbname=$database;charset=utf8mb4",
        $username,
        $dbPassword,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);