<?php  
session_start();
include '../includes/db_connect.php';

//  Admin check
if (!isset($_SESSION['admin_id'])) {
  header("Location: ../admin_login.php");
  exit;
}

//  Display success/error message
$msg = '';
if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
  $msg = "<div class='alert alert-success text-center' id='alert-msg'> User deleted successfully!</div>";
}
if (isset($_GET['msg']) && $_GET['msg'] === 'error') {
  $msg = "<div class='alert alert-danger text-center' id='alert-msg'> Error deleting user!</div>";
}

//  Fetch users
$result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Users</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; }
.card { border-radius: 15px; }
.alert { transition: opacity 0.5s ease-in-out; }
.table th, .table td { vertical-align: middle !important; }
.btn-back {
  background-color: #6c757d;
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 6px;
  font-weight: 500;
}
.btn-back:hover {
  background-color: #5a6268;
  color: white;
}
</style>
</head>

<body>

<div class="container py-5">
  <div class="card shadow-sm p-4">
    <h2 class="text-center mb-4"><i class="bi bi-people-fill"></i> Manage Users</h2>
    <?= $msg ?>
    <p class="text-muted mb-3">Total Users: <?= mysqli_num_rows($result) ?></p>

    <div class="table-responsive">
      <table class="table table-striped table-bordered text-center align-middle">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Registered On</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($user = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><?= $user['id'] ?></td>
              <td><?= htmlspecialchars($user['username']) ?></td>
              <td><?= htmlspecialchars($user['email']) ?></td>
              <td><?= $user['created_at'] ?></td>
              <td>
                <a href="delete_user.php?id=<?= $user['id'] ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Are you sure you want to delete this user permanently?');">
                   <i class="bi bi-trash"></i> Delete
                </a>
              </td>
            </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="5" class="text-muted">No users found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!--  Updated Back Button -->
    <div class="text-center mt-3">
      <a href="index.php" class="btn btn-back">
        ← Back to Dashboard
      </a>
    </div>

  </div>
</div>

<script>
//  Auto-hide alert after 3 seconds
setTimeout(() => {
  const alert = document.getElementById('alert-msg');
  if (alert) {
    alert.style.opacity = '0';
    setTimeout(() => alert.remove(), 500);
  }
}, 3000);
</script>

</body>
</html>
