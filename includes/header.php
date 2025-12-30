<?php   
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Roomies</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm fixed-top">
    <div class="container">
      <a class="navbar-brand text-white fw-bold" href="index.php">Roomies</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link text-white" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="rooms.php">Rooms</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="hostels.php">Hostels</a></li>
         <li class="nav-item"><a class="nav-link text-white" href="#about">About Us</a></li>
         <li class="nav-item"><a class="nav-link text-white" href="#contact">Contact Us</a></li>
        </ul>

        <?php if (isset($_SESSION['user_id'])): ?>
          <!-- When logged in -->
          <a href="dashboard.php" class="btn btn-outline-light rounded-pill me-2">Dashboard</a>
          <a href="logout.php" class="btn btn-danger rounded-pill">Logout</a>
        <?php else: ?>
          <!-- When not logged in -->
          <a href="login.php" class="btn btn-outline-light rounded-pill me-2">Login</a>
          <a href="signup.php" class="btn btn-primary rounded-pill">Signup</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>
