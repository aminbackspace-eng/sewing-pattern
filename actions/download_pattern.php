<?php
/**
 * actions/download_pattern.php
 * Simulates a pattern download for demonstration purposes.
 */

require_once '../config/db.php';
require_once '../includes/functions.php';

// In a real app, we would verify payment/access here.
// For this demo, we'll allow downloading a sample pattern.

$product_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($product_id <= 0) {
    die("Invalid product ID.");
}

// Fetch the product's PDF file path
$stmt = $pdo->prepare("SELECT pdf_file, name FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product || empty($product->pdf_file)) {
    die("Error: No PDF pattern found for this product.");
}

$file_path = '../' . $product->pdf_file;

// Verify file existence
if (!file_exists($file_path)) {
    die("Error: The PDF file could not be found via path: " . htmlspecialchars($file_path));
}

// Get file info
$filename = basename($file_path);
$filesize = filesize($file_path);

// Set headers to force download
header('Content-Type: application/pdf');
header('Content-Description: File Transfer');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . $filesize);

// Clear output buffer to prevent corruption
ob_clean();
flush();

// specific check for 0 byte downloads
if ($filesize > 0) {
    readfile($file_path);
} else {
    die("Error: File is empty.");
}
exit;
