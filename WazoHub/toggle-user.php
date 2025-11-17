<?php
session_start();
require_once "../includes/db_connect.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    die("User ID not provided.");
}

// Get current status
$stmt = mysqli_prepare($conn, "SELECT active FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("User not found.");
}

$newStatus = $user['active'] ? 0 : 1;

// Update status
$stmt = mysqli_prepare($conn, "UPDATE users SET active = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "ii", $newStatus, $id);
mysqli_stmt_execute($stmt);

// Redirect back to user list
header("Location: manage-users.php");
exit();