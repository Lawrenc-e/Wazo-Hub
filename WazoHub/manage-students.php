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

// Fetch students from database
$query = "SELECT * FROM users";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Students</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      padding: 20px;
    }
    h2 {
      color: #1e3c72;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: left;
    }
    th {
      background-color: #1e3c72;
      color: white;
    }
    tr:hover {
      background-color: #f1f1f1;
    }
    .action-links a {
      margin-right: 10px;
      color: #2a5298;
      text-decoration: none;
    }
    .action-links a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<h2>Manage Students</h2>

<table>
  <tr>
    <th>Name</th>
    <th>Email</th>
    <th>Actions</th>
  </tr>

  <?php while ($student = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?= htmlspecialchars($student['fullname']) ?></td>
      <td><?= htmlspecialchars($student['email']) ?></td>
      <td class="action-links">
        <a href="edit-student.php?id=<?= $student['id'] ?>">Edit</a>
        <a href="delete-student.php?id=<?= $student['id'] ?>">Delete</a>
      </td>
    </tr>
  <?php } ?>

</table>

</body>
</html>