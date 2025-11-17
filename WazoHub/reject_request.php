<?php
session_start();
require_once "db_connect.php";

// Only mentors can reject
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mentor') {
    header("Location: index.php");
    exit();
}

$mentor_id = (int) $_SESSION['user']['id'];
$request_id = (int)($_GET['id'] ?? 0);

// You can pass a rejection reason via GET or POST. Here we use GET for simplicity.
$reason = trim($_GET['reason'] ?? '');

// Update the request to rejected
if ($request_id > 0) {
    $stmt = $conn->prepare("UPDATE mentorship_requests SET status='rejected', rejection_reason=? WHERE id=? AND (mentor_id=? OR mentor_id=0)");
    if ($stmt) {
        $stmt->bind_param("sii", $reason, $request_id, $mentor_id);
        $stmt->execute();
        $stmt->close();
    }
}

// Redirect back to dashboard
header("Location: mentor-dashboard.php");
exit();
