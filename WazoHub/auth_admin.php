<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Access control
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
?>
