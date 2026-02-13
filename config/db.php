<?php
// Configuration for database connection
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sewingpattern');

try {
    // Create a PDO connection
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);

    // Set display errors for development (set to false in production)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Set default fetch mode to object
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

} catch (PDOException $e) {
    // In case of error, show a friendly message or log it
    die("Database Connection Error: " . $e->getMessage());
}

// Start session globally if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
