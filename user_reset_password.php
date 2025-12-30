<?php
session_start();
include 'includes/db_connect.php';

$msg = "";
$type = "";

if (!isset($_SESSION['reset_email'])) {
    header("Location: user_forgot_password.php");
    exit;
}

$email = $_SESSION['reset_email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm_password']);

    if ($password === $confirm) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $update->bind_param("ss", $hashed, $email);
        
        if ($update->execute()) {
            unset($_SESSION['reset_email']);
            $msg = "Password updated successfully!";
            $type = "success";
        } else {
            $msg = "Error updating password!";
            $type = "danger";
        }
    } else {
        $msg = "Passwords do not match!";
        $type = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
<div class="card shadow-lg p-4 border-0 rounded-4" style="max-width:400px;width:100%;">
  <h5 class="text-center mb-3 text-primary fw-bold"> Reset Password</h5>

  <?php if (!empty($msg)): ?>
    <div class="alert alert-<?= $type ?> text-center"><?= $msg ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">New Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Confirm Password</label>
      <input type="password" name="confirm_password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success w-100 rounded-pill">Update Password</button>
  </form>

  <div class="text-center mt-3">
    <a href="login.php">← Back to Login</a>
  </div>
</div>
</body>
</html>
