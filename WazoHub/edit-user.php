<?php
session_start();
require_once "db_connect.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    die("User ID not provided.");
}

// Fetch user data
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("User not found.");
}

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $password = $_POST['password'];

    if (empty($fullname) || empty($email) || empty($role)) {
        $errors[] = "Name, email, and role are required.";
    }

    if (empty($errors)) {
        if (!empty($password)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $updateQuery = "UPDATE users SET fullname=?, email=?, role=?, password=? WHERE id=?";
            $stmt = mysqli_prepare($conn, $updateQuery);
            mysqli_stmt_bind_param($stmt, "ssssi", $fullname, $email, $role, $hashedPassword, $id);
        } else {
            $updateQuery = "UPDATE users SET fullname=?, email=?, role=? WHERE id=?";
            $stmt = mysqli_prepare($conn, $updateQuery);
            mysqli_stmt_bind_param($stmt, "sssi", $fullname, $email, $role, $id);
        }

        if (mysqli_stmt_execute($stmt)) {
            $success = "User updated successfully!";
        } else {
            $errors[] = "Update failed: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit User</title>
  <style>
    body { font-family: Arial; background: #f4f6f9; padding: 20px; }
    form { background: white; padding: 20px; border-radius: 10px; max-width: 500px; margin: auto; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    input, select { width: 100%; padding: 10px; margin: 10px 0; }
    button { background: #1e3c72; color: white; padding: 10px 20px; border: none; border-radius: 5px; }
    .message { color: green; }
    .error { color: red; }
  </style>
</head>
<body>

<h2>Edit User</h2>

<?php if ($success): ?>
  <p class="message"><?= $success ?></p>
<?php endif; ?>
<?php foreach ($errors as $error): ?>
  <p class="error"><?= $error ?></p>
<?php endforeach; ?>

<form method="POST">
  <label>Full Name</label>
  <input type="text" name="fullname" value="<?= htmlspecialchars($user['fullname']) ?>" required>

  <label>Email</label>
  <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

  <label>Role</label>
  <select name="role" required>
    <option value="student" <?= $user['role'] === 'student' ? 'selected' : '' ?>>Student</option>
    <option value="mentor" <?= $user['role'] === 'mentor' ? 'selected' : '' ?>>Mentor</option>
    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
  </select>

  <label>New Password (leave blank to keep current)</label>
  <input type="password" name="password">

  <button type="submit">Update User</button>
</form>

</body>
</html>