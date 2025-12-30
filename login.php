<?php
session_start();
$msg   = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';
$type  = $_GET['type'] ?? '';
?>
<!DOCTYPE html>  
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Roomies</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="d-flex justify-content-center align-items-center vh-100">
  <div class="card shadow-lg p-3 border-0 rounded-4" style="max-width: 360px; width: 100%;">
    
    <h5 class="text-center mb-3 fw-bold text-primary">Login</h5>

    <!--  Show Messages -->
    <?php if (!empty($msg)): ?>
      <div class="alert alert-<?= $type === 'success' ? 'success' : 'warning' ?> small py-2 text-center">
        <?= htmlspecialchars($msg) ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger small py-2 text-center"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login_action.php" class="small" onsubmit="return validateLoginForm()">
      <div class="mb-2">
        <label for="email" class="form-label">Email or Username</label>
        <input type="text" id="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
          <input type="password" id="password" name="password" class="form-control" required>
          <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password', 'loginEye')">
            <i class="bi bi-eye" id="loginEye"></i>
          </button>
        </div>
      </div>
      <button type="submit" class="btn btn-primary w-100 rounded-pill">Login</button>
    </form>

    <p class="mt-2 text-center small">
      <a href="user_forgot_password.php" class="text-decoration-none">Forgot Password?</a>
    </p>
    <p class="text-center small mb-0">Don’t have an account? 
      <a href="signup.php" class="fw-bold text-primary text-decoration-none">Register</a>
    </p>
  </div>
</div>

<!-- Inline JS -->
<script>
  function togglePassword(id, iconId) {
    let input = document.getElementById(id);
    let icon = document.getElementById(iconId);

    if (input.type === "password") {
      input.type = "text";
      icon.classList.replace("bi-eye", "bi-eye-slash");
    } else {
      input.type = "password";
      icon.classList.replace("bi-eye-slash", "bi-eye");
    }
  }

  function validateLoginForm() {
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;

    if (email.trim() === "" || password.trim() === "") {
      alert("Please fill all fields!");
      return false;
    }
    return true;
  }
</script>
</body>
</html>
