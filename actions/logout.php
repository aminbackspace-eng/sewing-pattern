<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

session_unset();
session_destroy();

// Redirect to home with a success message
session_start();
set_flash_message('success', 'Logged out successfully!');
redirect('../index.php');
?>