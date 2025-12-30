<!DOCTYPE html>  
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Signup - Roomies</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="d-flex justify-content-center align-items-center vh-100">
  <div class="card shadow-lg p-3 border-0 rounded-4" style="max-width: 360px; width: 100%;">

    <!-- ✅ Show messages from URL -->
    <?php if (isset($_GET['msg'])): ?>
      <div class="alert alert-info small py-2 px-3">
        <?= htmlspecialchars($_GET['msg']); ?>
      </div>
    <?php endif; ?>

    <h5 class="text-center mb-3 fw-bold text-success">Register</h5>
    <form method="POST" action="signup_action.php" class="small" onsubmit="return validateSignupForm()">
      <div class="mb-2">
        <label for="username" class="form-label">Username</label>
        <input type="text" id="username" name="username" class="form-control" required>
      </div>
      <div class="mb-2">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" class="form-control" required>
      </div>
      <div class="mb-2">
        <label for="phone" class="form-label">Phone Number</label>
        <input type="text" id="phone" name="phone" class="form-control" required>
      </div>
      <div class="mb-2">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
          <input type="password" id="password" name="password" class="form-control" required>
          <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password', 'signupEye1')">
            <i class="bi bi-eye" id="signupEye1"></i>
          </button>
        </div>
      </div>
      <div class="mb-3">
        <label for="confirm_password" class="form-label">Confirm Password</label>
        <div class="input-group">
          <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
          <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('confirm_password', 'signupEye2')">
            <i class="bi bi-eye" id="signupEye2"></i>
          </button>
        </div>
      </div>
      <button type="submit" class="btn btn-success w-100 rounded-pill">Register</button>
    </form>
    <p class="mt-2 text-center small">Already have an account? 
      <a href="login.php" class="fw-bold">Login</a>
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
      icon.classList.remove("bi-eye");
      icon.classList.add("bi-eye-slash");
    } else {
      input.type = "password";
      icon.classList.remove("bi-eye-slash");
      icon.classList.add("bi-eye");
    }
  }

  // Validate signup form before submit
  function validateSignupForm() {
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirm_password").value;

    if (password !== confirmPassword) {
      alert("Passwords do not match!");
      return false;
    }
    return true;
  }
</script>
</body>
</html>
