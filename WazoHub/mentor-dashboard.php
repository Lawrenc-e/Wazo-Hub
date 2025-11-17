<?php
session_start();
require_once "db_connect.php";

// Ensure mentor is logged in
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mentor') {
    header("Location: index.php");
    exit();
}

$mentor_id = (int) $_SESSION['user']['id'];
$fullname = htmlspecialchars($_SESSION['user']['fullname']);

// Helper function for count queries
function fetch_count($conn, $query, $types = null, ...$params) {
  $stmt = $conn->prepare($query);
  if (!$stmt) return 0;
  if ($types) $stmt->bind_param($types, ...$params);
  if (!$stmt->execute()) { $stmt->close(); return 0; }
  $stmt->bind_result($count);
  $stmt->fetch();
  $stmt->close();
  return intval($count);
}

// Stats
$assigned_count = fetch_count($conn, "SELECT COUNT(*) FROM mentor_student_relationships WHERE mentor_id = ?", "i", $mentor_id);
$sessions_week = fetch_count($conn, "SELECT COUNT(*) FROM mentorship_sessions WHERE mentor_id = ? AND session_date BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 7 DAY)", "i", $mentor_id);
$recent_progress = fetch_count($conn, "
  SELECT COUNT(pr.id) FROM progress_reports pr
  JOIN mentor_student_relationships ms ON pr.user_id = ms.student_id
  WHERE ms.mentor_id = ? AND pr.created_at >= DATE_SUB(NOW(), INTERVAL 14 DAY)
", "i", $mentor_id);
$pitches_to_assess = fetch_count($conn, "
  SELECT COUNT(p.id) FROM pitches p
  JOIN mentor_student_relationships ms ON p.user_id = ms.student_id
  WHERE ms.mentor_id = ? AND p.id NOT IN (SELECT pitch_id FROM pitch_assessments WHERE mentor_id = ?)
", "ii", $mentor_id, $mentor_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Mentor Dashboard - Wazo Hub</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; font-family: 'Poppins', sans-serif; background: #f3f6fc; color: #333; }
    .sidebar { position: fixed; width: 240px; height: 100vh; background: linear-gradient(135deg, #1e3c72, #2a5298); color: #fff; padding: 30px 20px; display: flex; flex-direction: column; justify-content: space-between; }
    .sidebar h2 { text-align: center; margin-bottom: 30px; font-size: 22px; }
    .sidebar a { display: flex; align-items: center; gap: 10px; color: #fff; text-decoration: none; padding: 12px; border-radius: 10px; margin-bottom: 10px; transition: all .3s ease; }
    .sidebar a:hover { background: rgba(255,255,255,0.15); transform: translateX(4px); }
    .main { margin-left: 260px; padding: 40px; }
    .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
    .topbar h1 { font-size: 26px; font-weight: 600; }
    .logout-btn { background: #1e3c72; color: #fff; padding: 10px 18px; border-radius: 8px; text-decoration: none; transition: background .3s; }
    .logout-btn:hover { background: #2a5298; }
    .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
    .card { background: #fff; border-radius: 14px; padding: 25px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); transition: transform .2s; }
    .card:hover { transform: translateY(-3px); }
    .stat { text-align: center; }
    .stat strong { font-size: 32px; display: block; color: #1e3c72; }
    .stat div { color: #555; font-weight: 500; }
    .actions a { display: inline-block; margin: 8px 10px 0 0; padding: 10px 14px; background: #1e3c72; color: #fff; border-radius: 8px; text-decoration: none; font-size: 14px; transition: background .3s; }
    .actions a:hover { background: #2a5298; }
    .session-item { background: #f7faff; border-radius: 10px; padding: 15px; margin-bottom: 12px; border-left: 5px solid #1e3c72; }
    .session-item strong { color: #1e3c72; }
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    table th, table td { border: 1px solid #ddd; padding: 10px; text-align: left; font-size: 14px; vertical-align: middle; }
    table th { background: #1e3c72; color: white; }
    .approve-btn { background: #28a745; color: #fff; padding: 6px 10px; border-radius: 6px; text-decoration: none; }
    .reject-btn { background: #dc3545; color: #fff; padding: 6px 10px; border-radius: 6px; text-decoration: none; }
    .small-muted { font-size: 13px; color: #666; }
    @media (max-width: 800px) { .sidebar { display: none; } .main { margin: 0; padding: 20px; } }
  </style>
</head>
<body>
  <div class="sidebar">
    <div>
      <h2><i class="fas fa-chalkboard-teacher"></i> Mentor Panel</h2>
      <a href="mentor-dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
      <a href="review-progress.php"><i class="fas fa-tasks"></i> Review Progress</a>
      <a href="provide-feedback.php"><i class="fas fa-comment-dots"></i> Feedback</a>
      <a href="schedule-session.php"><i class="fas fa-calendar-alt"></i> Schedule Session</a>
      <a href="assess-pitch.php"><i class="fas fa-lightbulb"></i> Assess Pitch</a>
    </div>
    <a href="logout.php" class="logout-btn">Logout</a>
  </div>

  <div class="main">
    <div class="topbar">
      <h1>Welcome, <?= $fullname ?></h1>
    </div>

    <div class="stats">
      <div class="card stat"><strong><?= $assigned_count ?></strong><div>Assigned Students</div></div>
      <div class="card stat"><strong><?= $sessions_week ?></strong><div>Sessions (This Week)</div></div>
      <div class="card stat"><strong><?= $recent_progress ?></strong><div>Recent Progress Reports</div></div>
      <div class="card stat"><strong><?= $pitches_to_assess ?></strong><div>Pitches to Assess</div></div>
    </div>

    <div class="card">
      <h3>Quick Actions</h3>
      <div class="actions">
        <a href="review-progress.php">Review Progress</a>
        <a href="provide-feedback.php">Provide Feedback</a>
        <a href="schedule-session.php">Schedule Session</a>
        <a href="assess-pitch.php">Assess Pitch</a>
      </div>
    </div>

    <div class="card">
      <h3>Upcoming Mentorship Sessions</h3>
      <?php
      $stmt = $conn->prepare("
        SELECT ms.id, u.fullname AS student_name, ms.topic, ms.session_date, ms.status
        FROM mentorship_sessions ms
        JOIN users u ON ms.student_id = u.id
        WHERE ms.mentor_id = ?
        ORDER BY ms.session_date ASC
        LIMIT 6
      ");
      if ($stmt) {
        $stmt->bind_param("i", $mentor_id);
        if ($stmt->execute()) {
          $res = $stmt->get_result();
          if ($res->num_rows === 0) {
            echo "<p>No scheduled sessions yet. Schedule one to connect with your mentees.</p>";
          } else {
            while ($r = $res->fetch_assoc()) {
              echo "<div class='session-item'>
                      <strong>".htmlspecialchars($r['student_name'])."</strong> — <em>".htmlspecialchars($r['topic'])."</em>
                      <div class='small-muted'>📅 ".htmlspecialchars($r['session_date'])." — ".ucfirst(htmlspecialchars($r['status']))."</div>
                    </div>";
            }
          }
        } else {
          echo "<p class='small-muted'>Could not fetch sessions.</p>";
        }
        $stmt->close();
      } else {
        echo "<p class='small-muted'>Sessions query prepare failed.</p>";
      }
      ?>
    </div>

    <div class="card">
      <h3>Pending Student Requests</h3>
      <?php
      $req_sql = "
        SELECT mr.id, mr.topic, mr.details, mr.preferred_date, mr.status, mr.created_at,
               u.fullname AS student_name, u.email AS student_email
        FROM mentorship_requests mr
        JOIN users u ON mr.user_id = u.id
        WHERE (mr.mentor_id = ? OR mr.mentor_id = 0) AND mr.status = 'pending'
        ORDER BY mr.created_at DESC
      ";

      $stmt = $conn->prepare($req_sql);
      if ($stmt) {
        $stmt->bind_param("i", $mentor_id);
        if ($stmt->execute()) {
          $result = $stmt->get_result();
          if ($result->num_rows === 0) {
            echo "<p>No pending requests at the moment.</p>";
          } else {
            echo "<table>
                    <tr>
                      <th>Student</th>
                      <th>Email</th>
                      <th>Topic</th>
                      <th>Details</th>
                      <th>Preferred Time</th>
                      <th>Requested</th>
                      <th>Action</th>
                    </tr>";
            while ($row = $result->fetch_assoc()) {
              $id = (int)$row['id'];
              echo "<tr>
                      <td>".htmlspecialchars($row['student_name'])."</td>
                      <td>".htmlspecialchars($row['student_email'])."</td>
                      <td>".htmlspecialchars($row['topic'])."</td>
                      <td>".nl2br(htmlspecialchars($row['details']))."</td>
                      <td>".htmlspecialchars($row['preferred_date'])."</td>
                      <td class='small-muted'>".htmlspecialchars($row['created_at'])."</td>
                      <td>
                        <a href='approve_request.php?id={$id}' class='approve-btn'>Approve</a>
                        <a href='reject_request.php?id={$id}' onclick='return rejectReason(this);' class='reject-btn'>Reject</a>
                      </td>
                    </tr>";
            }
            echo "</table>";
          }
        } else {
          echo "<p class='small-muted'>Request query execute failed.</p>";
        }
        $stmt->close();
      } else {
        echo "<p class='small-muted'>Could not prepare request list query. Check DB table/columns.</p>";
      }
      ?>
    </div>
  </div>

<script>
function rejectReason(el) {
    let reason = prompt("Enter rejection reason (optional):");
    if(reason === null) return false; // cancelled
    el.href += "&reason=" + encodeURIComponent(reason);
    return true;
}
</script>

</body>
</html>
