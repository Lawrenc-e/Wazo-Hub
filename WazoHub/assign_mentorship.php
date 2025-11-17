<?php
require_once "auth_admin.php";
require_once "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = intval($_POST['student_id']);
    $mentor_id = intval($_POST['mentor_id']);
    $topic = trim($_POST['topic']);

    $check = $conn->prepare("SELECT * FROM mentorship_requests WHERE user_id=? AND mentor_id=?");
    $check->bind_param("ii", $student_id, $mentor_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('This student is already assigned to this mentor.'); window.location='admin_dashboard.php';</script>";
        exit;
    }

    $sql = $conn->prepare("INSERT INTO mentorship_requests (user_id, mentor_id, topic, status) VALUES (?, ?, ?, 'pending')");
    $sql->bind_param("iis", $student_id, $mentor_id, $topic);

    if ($sql->execute()) {
        echo "<script>alert('Mentorship assigned successfully!'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error assigning mentorship. Please try again.'); window.location='admin_dashboard.php';</script>";
    }
}
?>
