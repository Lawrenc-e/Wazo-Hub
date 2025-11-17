<?php
session_start();
require_once "db_connect.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Basic validation
    if (empty($fullname) || empty($email) || empty($password) || empty($role)) {
        $errors[] = "All fields are required.";
    }

    // Insert into database
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $fullname, $email, $hashedPassword, $role);

        if (mysqli_stmt_execute($stmt)) {
            $success = "User added successfully!";
        } else {
            $errors[] = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add User</title>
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

<h2>Add New User</h2>

<?php if ($success): ?>
  <p class="message"><?= $success ?></p>
<?php endif; ?>

<?php foreach ($errors as $error): ?>
  <p class="error"><?= $error ?></p>
<?php endforeach; ?>

<form method="POST">
  <label>Full Name</label>
  <input type="text" name="fullname" required>

  <label>Email</label>
  <input type="email" name="email" required>

  <label>Password</label>
  <input type="password" name="password" required>

  <label>Role</label>
  <select name="role" required>
    <option value="">Select Role</option>
    <option value="student">Student</option>
    <option value="mentor">Mentor</option>
    <option value="admin">Admin</option>
  </select>

  <button type="submit">Add User</button>
</form>

</body>
</html>