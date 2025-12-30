<?php
session_start();
include '../includes/db_connect.php';

// Check login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

$admin_id = $_SESSION['admin_id'];
$query = "SELECT * FROM admins WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

$admin_name = $_SESSION['admin_name'] ?? 'Admin';
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Profile | Roomies</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(90deg, #0d6efd, #004aad);">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-house-door-fill me-2"></i>Roomies Admin</a>
    <div class="d-flex align-items-center">
      <span class="text-white me-3"> <?= htmlspecialchars($admin_name) ?></span>
      <a href="index.php" class="btn btn-light btn-sm me-2">Dashboard</a>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<!-- Profile Section -->
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white text-center py-3">
          <h4 class="mb-0">👤 Admin Profile</h4>
        </div>
        <div class="card-body p-4">
          <form action="update_profile.php" method="POST">
            <div class="mb-3">
              <label class="form-label fw-semibold">Full Name</label>
              <input type="text" name="name" class="form-control" 
                     value="<?= htmlspecialchars($admin['name']) ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Email</label>
              <input type="email" name="email" class="form-control"
                     value="<?= htmlspecialchars($admin['email']) ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">New Password (optional)</label>
              <input type="password" name="password" class="form-control" 
                     placeholder="Leave blank to keep current password">
            </div>

            <div class="d-flex justify-content-between">
              <a href="index.php" class="btn btn-secondary">← Back</a>
              <button type="submit" class="btn btn-primary"> Update Profile</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if ($msg): ?>
<script>
Swal.fire({
  icon: 'success',
  title: 'Profile Updated!',
  text: '<?= htmlspecialchars($msg) ?>',
  confirmButtonColor: '#0d6efd'
});
</script>
<?php endif; ?>

</body>
</html>
