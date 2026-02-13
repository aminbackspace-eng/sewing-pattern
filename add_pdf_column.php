<?php
require_once 'config/db.php';

try {
    // Check if column already exists
    $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'pdf_file'");

    if ($stmt->rowCount() == 0) {
        // Add pdf_file column to products table
        $pdo->exec("ALTER TABLE products ADD COLUMN pdf_file VARCHAR(255) DEFAULT NULL AFTER image");
        echo "✓ Successfully added 'pdf_file' column to products table!<br>";
    } else {
        echo "✓ Column 'pdf_file' already exists in products table.<br>";
    }

    echo "<br><strong>Database migration completed successfully!</strong><br>";
    echo "<a href='admin/patterns.php'>Go to Admin Patterns Page</a>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>