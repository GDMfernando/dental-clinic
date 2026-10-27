<?php
// Copy this file to config/db.php and enter your own database details.
// config/db.php is excluded from Git, so real credentials are never pushed.
$host     = 'localhost';
$dbname   = 'dental_clinic';
$username = 'your_db_username';
$password = 'your_db_password';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Database connection failed.');
}