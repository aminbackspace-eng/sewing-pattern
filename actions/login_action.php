<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        set_flash_message('danger', 'Please enter email and password.');
        redirect('../pages/login.php');
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user->password)) {
        // Sign in successful
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_name'] = $user->first_name;
        $_SESSION['user_email'] = $user->email;

        set_flash_message('success', "Welcome back, " . $user->first_name . "!");
        redirect('../index.php');
    } else {
        set_flash_message('danger', 'Invalid email or password.');
        redirect('../pages/login.php');
    }
} else {
    redirect('../pages/login.php');
}
?>