<?php
// Database configuration and PDO connection for Vehicle Rental Information System
$dbHost = '127.0.0.1';
$dbName = 'noche2450123';
$dbUser = 'noche2450123';
$dbPass = 'noche2450123';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed. Please import database.sql into MySQL and verify config.php.');
}
