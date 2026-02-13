<?php
require_once 'config/db.php';

$sql = file_get_contents('database.sql');

try {
    $pdo->exec($sql);
    echo "Database tables created and initialized successfully!";
} catch (PDOException $e) {
    echo "Error creating tables: " . $e->getMessage();
}
?>