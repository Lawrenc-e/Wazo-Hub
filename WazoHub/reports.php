<?php
session_start();
require_once "db_connect.php";

// Redirect if not logged in or not an admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Check database connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Initialize counts
$studentCount = 0;
$mentorCount = 0;

// Fetch student count
$studentQuery = "SELECT COUNT(*) AS total FROM users";
$studentResult = mysqli_query($conn, $studentQuery);

if ($studentResult) {
    $studentRow = mysqli_fetch_assoc($studentResult);
    $studentCount = $studentRow['total'];
} else {
    echo "<p style='color:red;'>Error fetching student count: " . mysqli_error($conn) . "</p>";
}

// Fetch mentor count
$mentorQuery = "SELECT COUNT(*) AS total FROM users";
$mentorResult = mysqli_query($conn, $mentorQuery);

if ($mentorResult) {
    $mentorRow = mysqli_fetch_assoc($mentorResult);
    $mentorCount = $mentorRow['total'];
} else {
    echo "<p style='color:red;'>Error fetching mentor count: " . mysqli_error($conn) . "</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Reports</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      padding: 20px;
    }
    h2 {
      color: #1e3c72;
    }
    ul {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      list-style: none;
    }
    li {
      padding: 10px 0;
      font-size: 1.1em;
    }
  </style>
</head>
<body>

<h2>System Reports</h2>
<ul>
  <li>Total Students: <?= $studentCount ?></li>
  <li>Total Mentors: <?= $mentorCount ?></li>
</ul>

</body>
</html>