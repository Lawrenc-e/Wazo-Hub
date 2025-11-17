<?php
session_start();
require_once "auth_admin.php";
require_once "db_connect.php";

// Redirect if not logged in or not admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Handle activate/deactivate actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $userId = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action === 'activate') {
        $stmt = $conn->prepare("UPDATE users SET status = 'active', updated_at = NOW() WHERE id = ?");
    } elseif ($action === 'deactivate') {
        $stmt = $conn->prepare("UPDATE users SET status = 'inactive', updated_at = NOW() WHERE id = ?");
    }

    if (isset($stmt)) {
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: manage-users.php");
    exit();
}

// Fetch all users
$sql = "SELECT id, fullname, email, role, status, updated_at 
        FROM users 
        ORDER BY id DESC";
$result = $conn->query($sql);


// Debug if query fails
if (!$result) {
    die("Database query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Users | Wazo Hub</title>
  <style>
    body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 0;
    }

    .sidebar {
      width: 220px;
      height: 100vh;
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      color: white;
      position: fixed;
      top: 0;
      left: 0;
      padding: 20px;
    }

    .sidebar a {
      display: block;
      color: white;
      text-decoration: none;
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 10px;
      transition: background 0.3s;
    }

    .sidebar a:hover {
      background: rgba(255, 255, 255, 0.2);
    }

    .main-content {
      margin-left: 240px;
      padding: 30px;
    }

    .card {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }

    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: left;
    }

    th {
      background: #1e3c72;
      color: white;
    }

    tr:nth-child(even) {
      background: #f9f9f9;
    }

    .btn {
      padding: 8px 12px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      text-decoration: none;
      font-weight: bold;
    }

    .activate {
      background: #28a745;
      color: white;
    }

    .deactivate {
      background: #dc3545;
      color: white;
    }
  </style>
</head>
<body>

  <div class="sidebar">
    <h2>Wazo Hub Admin</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="manage-users.php">Manage Users</a>
    <a href="project-categories.php">Project Categories</a>
    <a href="logout.php">Logout</a>
  </div>

  <div class="main-content">
    <div class="card">
      <h2>Manage Users</h2>
      <p>Activate or deactivate users in the system.</p>

      <table>
        <tr>
          <th>ID</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Role</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id']; ?></td>
            <td><?= htmlspecialchars($row['fullname']); ?></td>
            <td><?= htmlspecialchars($row['email']); ?></td>
            <td><?= ucfirst($row['role']); ?></td>
            <td><?= ucfirst($row['status']); ?></td>
            <td>
              <?php if ($row['status'] === 'inactive'): ?>
                <a class="btn activate" href="?action=activate&id=<?= $row['id']; ?>">Activate</a>
              <?php else: ?>
                <a class="btn deactivate" href="?action=deactivate&id=<?= $row['id']; ?>">Deactivate</a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      </table>
    </div>
  </div>

</body>
</html>
