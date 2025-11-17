<?php
session_start();
require_once "db_connect.php";
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') { header("Location: index.php"); exit(); }
$user = $_SESSION['user']; $uid = $user['id'];
$errors=[]; $success='';

if ($_SERVER['REQUEST_METHOD']==='POST'){
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    if (empty($title)) $errors[] = "Title required.";
    if (!isset($_FILES['pitch']) || $_FILES['pitch']['error'] !== UPLOAD_ERR_OK) $errors[] = "Upload a pitch file.";
    else {
        $f = $_FILES['pitch'];
        $fname = basename($f['name']);
        $ftype = $f['type'];
        $fdata = file_get_contents($f['tmp_name']);
        if ($fdata === false) $errors[] = "Could not read uploaded file.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO pitches (user_id,title,filename,mimetype,filedata,description) VALUES (?,?,?,?,?,?)");
        $null = NULL;
        $stmt->bind_param("issbss", $uid, $title, $fname, $ftype, $null, $desc);
        /* Using send_long_data depending on driver: easiest is to use mysqli_stmt::send_long_data */
        // Workaround: bind as blob using 'b' placeholder and send long data:
        $stmt->send_long_data(3, $fdata);
        if ($stmt->execute()) $success = "Pitch uploaded successfully.";
        else $errors[] = "DB error saving pitch.";
        $stmt->close();
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Upload Pitch</title>
<style>body{font-family:"Segoe UI",Tahoma,sans-serif;margin:0;background:#f4f6f9}.sidebar{width:220px;position:fixed;left:0;top:0;height:100vh;background:linear-gradient(135deg,#1e3c72,#2a5298);color:#fff;padding:20px}.main{margin-left:240px;padding:30px}.card{background:#fff;padding:20px;border-radius:12px;box-shadow:0 3px 8px rgba(0,0,0,0.08)}input,textarea{width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:6px}button{background:#1e3c72;color:#fff;padding:10px 14px;border:none;border-radius:6px;cursor:pointer}.msg{padding:10px;margin-bottom:10px;border-radius:6px}.err{background:#ffe6e6;color:#7a1a1a}.ok{background:#e6ffef;color:#0a7a3a}</style>
</head>
<body>
  <div class="sidebar"><h2>Student Panel</h2><a href="dashboard.php" style="color:#fff">Dashboard</a></div>
  <div class="main">
    <div class="card">
      <h2>Pitch Upload Module</h2>
      <?php if($errors) foreach($errors as $e) echo "<div class='msg err'>".htmlspecialchars($e)."</div>"; ?>
      <?php if($success) echo "<div class='msg ok'>".htmlspecialchars($success)."</div>"; ?>
      <form method="post" action="" enctype="multipart/form-data">
        <label>Title</label>
        <input type="text" name="title" required>
        <label>Description (optional)</label>
        <textarea name="description" rows="4"></textarea>
        <label>Upload file (PDF, PPTX recommended)</label>
        <input type="file" name="pitch" accept=".pdf,.ppt,.pptx,.doc,.docx" required>
        <button type="submit">Upload Pitch</button>
      </form>
    </div>
  </div>
</body>
</html>
