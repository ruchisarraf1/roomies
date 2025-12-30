<?php
include 'includes/db_connect.php';
$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);

    $sql = "SELECT * FROM admins WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $token = bin2hex(random_bytes(16));
        $expires = date("Y-m-d H:i:s", strtotime("+15 minutes"));

        $update = $conn->prepare("UPDATE admins SET reset_token=?, reset_expires=? WHERE email=?");
        $update->bind_param("sss", $token, $expires, $email);
        $update->execute();

        $reset_link = "http://localhost/ROOMIES/reset_password.php?token=" . $token;

        //  Display reset link (for now — no email setup yet)
        $msg = "<div class='alert alert-success text-center'>
                  Reset link (valid for 15 mins): <br>
                  <a href='$reset_link'>$reset_link</a>
                </div>";
    } else {
        $msg = "<div class='alert alert-danger text-center'>Admin email not found!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">
<div class="card shadow p-4" style="width:400px;">
  <h4 class="text-center mb-3"> Forgot Password</h4>
  <?= $msg ?>
  <form method="POST">
    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
  </form>
  <div class="text-center mt-3">
    <a href="admin_login.php">← Back to Login</a>
  </div>
</div>
</body>
</html>
