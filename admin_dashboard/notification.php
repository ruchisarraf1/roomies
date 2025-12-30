<?php
session_start();
include '../includes/db_connect.php';

//  Verify admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php?msg=Please login first&type=error");
    exit;
}

$admin_id = $_SESSION['admin_id'];

//  Mark all unread admin notifications as read
$mark_read = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE user_type = 'admin' AND is_read = 0");
$mark_read->execute();
$mark_read->close();

//  Fetch all admin notifications
$stmt = $conn->prepare("SELECT * FROM notifications WHERE user_type = 'admin' ORDER BY created_at DESC");
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Notifications | Roomies</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <h2 class="mb-4 text-center"><i class="bi bi-bell-fill"></i> Admin Notifications</h2>

  <?php if ($result->num_rows > 0): ?>
    <div class="list-group shadow-sm">
      <?php while ($n = $result->fetch_assoc()): ?>
        <div class="list-group-item d-flex justify-content-between align-items-start">
          <div>
            <p class="mb-1"><?= htmlspecialchars($n['message']); ?></p>
            <small class="text-muted"><?= date("M d, Y h:i A", strtotime($n['created_at'])); ?></small>
          </div>
          <?php if (!$n['is_read']): ?>
            <span class="badge bg-warning text-dark">New</span>
          <?php endif; ?>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <p class="text-muted text-center">No notifications found.</p>
  <?php endif; ?>

  <div class="text-center mt-4">
    <a href="admin_dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
  </div>
</div>

</body>
</html>
