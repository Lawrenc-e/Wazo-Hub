<?php
session_start();
require_once "auth_admin.php";
require_once "db_connect.php";

// Restrict to admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Add Category
if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO project_categories (name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $desc);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: project-categories.php");
    exit();
}

// Edit Category
if (isset($_POST['edit'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $stmt = $conn->prepare("UPDATE project_categories SET name = ?, description = ? WHERE id = ?");
    $stmt->bind_param("ssi", $name, $desc, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: project-categories.php");
    exit();
}

// Delete Category
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM project_categories WHERE id = $id");
    header("Location: project-categories.php");
    exit();
}

// Fetch all categories
$result = $conn->query("SELECT * FROM project_categories ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Project Categories | Wazo Hub</title>
  <style>
    body { font-family: 'Segoe UI', Tahoma; background: #f4f6f9; margin: 0; }
    .sidebar {
      width: 220px; height: 100vh;
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      color: white; position: fixed; top: 0; left: 0; padding: 20px;
    }
    .sidebar a {
      display: block; color: white; text-decoration: none;
      padding: 12px; border-radius: 8px; margin-bottom: 10px;
      transition: background 0.3s;
    }
    .sidebar a:hover { background: rgba(255,255,255,0.2); }
    .main { margin-left: 240px; padding: 30px; }
    .card {
      background: white; padding: 20px; border-radius: 12px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
    th { background: #1e3c72; color: white; }
    tr:nth-child(even) { background: #f9f9f9; }
    .btn {
      padding: 8px 12px; border: none; border-radius: 6px;
      cursor: pointer; text-decoration: none; font-weight: bold;
    }
    .delete { background: #dc3545; color: white; }
    .edit { background: #007bff; color: white; }
    .add-form input, .add-form textarea {
      width: 100%; padding: 8px; margin-bottom: 10px;
      border-radius: 6px; border: 1px solid #ccc;
    }
    .add-form button {
      background: #1e3c72; color: white; border: none;
      padding: 10px 15px; border-radius: 6px; cursor: pointer;
    }

    /* Edit Modal */
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0; top: 0;
      width: 100%; height: 100%;
      background-color: rgba(0,0,0,0.5);
      justify-content: center;
      align-items: center;
    }
    .modal-content {
      background: white; padding: 20px;
      border-radius: 10px; width: 400px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    .close {
      float: right; cursor: pointer;
      font-size: 20px; color: #555;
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

<div class="main">
  <div class="card">
    <h2>Project Categories</h2>
    <form class="add-form" method="POST">
      <input type="text" name="name" placeholder="Category name" required>
      <textarea name="description" placeholder="Category description"></textarea>
      <button type="submit" name="add">Add Category</button>
    </form>

    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Created At</th>
        <th>Action</th>
      </tr>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id']; ?></td>
        <td><?= htmlspecialchars($row['name']); ?></td>
        <td><?= htmlspecialchars($row['description']); ?></td>
        <td><?= $row['created_at']; ?></td>
        <td>
          <button class="btn edit" onclick="openEditModal(<?= $row['id']; ?>, '<?= htmlspecialchars(addslashes($row['name'])); ?>', '<?= htmlspecialchars(addslashes($row['description'])); ?>')">Edit</button>
          <a class="btn delete" href="?delete=<?= $row['id']; ?>" onclick="return confirm('Delete this category?');">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal()">&times;</span>
    <h3>Edit Category</h3>
    <form method="POST">
      <input type="hidden" id="editId" name="id">
      <input type="text" id="editName" name="name" placeholder="Category name" required>
      <textarea id="editDesc" name="description" placeholder="Category description"></textarea>
      <button type="submit" name="edit">Update Category</button>
    </form>
  </div>
</div>

<script>
function openEditModal(id, name, desc) {
  document.getElementById("editId").value = id;
  document.getElementById("editName").value = name;
  document.getElementById("editDesc").value = desc;
  document.getElementById("editModal").style.display = "flex";
}
function closeModal() {
  document.getElementById("editModal").style.display = "none";
}
window.onclick = function(e) {
  const modal = document.getElementById("editModal");
  if (e.target === modal) closeModal();
}
</script>

</body>
</html>
