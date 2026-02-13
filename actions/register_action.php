<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = clean_input($_POST['first_name'] ?? '');
    $last_name = clean_input($_POST['last_name'] ?? '');
    $email = clean_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Simple Validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        set_flash_message('danger', 'All fields are required.');
        redirect('../pages/register.php');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_flash_message('danger', 'Invalid email format.');
        redirect('../pages/register.php');
    }

    if ($password !== $confirm_password) {
        set_flash_message('danger', 'Passwords do not match.');
        redirect('../pages/register.php');
    }

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        set_flash_message('danger', 'Email already registered.');
        redirect('../pages/register.php');
    }

    // Hash password and insert
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");
        $stmt->execute([$first_name, $last_name, $email, $hashed_password]);

        set_flash_message('success', 'Account created successfully! Please sign in.');
        redirect('../pages/login.php');
    } catch (PDOException $e) {
        set_flash_message('danger', 'Something went wrong. Please try again.');
        redirect('../pages/register.php');
    }
} else {
    redirect('../pages/register.php');
}
?>