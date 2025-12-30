<?php
include 'includes/db_connect.php';
$msg = "";
$token = $_GET['token'] ?? '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = $_POST['token'];
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM admins WHERE reset_token=? AND reset_expires > NOW()";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE admins SET password=?, reset_token=NULL, reset_expires=NULL WHERE reset_token=?");
        $update->bind_param("ss", $hashed, $token);
        $update->execute();

        header("Location: admin_login.php?msg=Password reset successfully&type=success");
        exit;
    } else {
        $msg = "<div class='alert alert-danger text-center'>Invalid or expired token!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">
<div class="card shadow p-4" style="width:400px;">
  <h4 class="text-center mb-3"> Reset Password</h4>
  <?= $msg ?>
  <?php if ($token && empty($msg)): ?>
  <form method="POST">
    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
    <div class="mb-3">
      <label>New Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success w-100">Reset Password</button>
  </form>
  <?php endif; ?>
  <div class="text-center mt-3">
    <a href="admin_login.php">← Back to Login</a>
  </div>
</div>
</body>
</html>
