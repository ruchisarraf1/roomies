<?php
session_start();
include 'includes/db_connect.php';

$msg = "";
$type = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    
    $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows === 1) {
        $_SESSION['reset_email'] = $email;
        header("Location: user_reset_password.php");
        exit;
    } else {
        $msg = "Email not found!";
        $type = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Forgot Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
<div class="card shadow-lg p-4 border-0 rounded-4" style="max-width:400px;width:100%;">
  <h5 class="text-center mb-3 text-primary fw-bold"> Forgot Password</h5>

  <?php if (!empty($msg)): ?>
    <div class="alert alert-<?= $type ?> text-center"><?= $msg ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Enter your registered email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary w-100 rounded-pill">Next</button>
  </form>

  <div class="text-center mt-3">
    <a href="login.php">← Back to Login</a>
  </div>
</div>
</body>
</html>
