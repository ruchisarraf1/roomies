<?php     
session_start();
include '../includes/db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php?msg=Please+login+to+continue&type=error");
    exit;
}

//  Session timeout (30 mins inactivity)
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
    session_unset();
    session_destroy();
    header("Location: ../admin_login.php?msg=Session+expired,+please+login+again&type=error");
    exit;
}
$_SESSION['last_activity'] = time(); // update timestamp

$admin_name = $_SESSION['admin_name'] ?? 'Admin';

//  Active page check for sidebar
$current_page = basename($_SERVER['PHP_SELF']);

//  Fetch quick summary counts
$total_rooms = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM rooms"))['total'];
$total_hostels = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM hostels"))['total'];
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
$pending_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings WHERE status='pending'"))['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
      margin: 0;
      padding: 0;
    }

    /* Sidebar */
    .sidebar {
      height: 100vh;
      background-color: #0d6efd;
      color: white;
      padding-top: 30px;
      position: fixed;
      width: 250px;
      overflow-y: auto;
    }

    .sidebar h4 {
      font-weight: bold;
      text-align: center;
      margin-bottom: 20px;
      padding: 0 10px;
    }

    .sidebar .admin-name {
      font-size: 13px;
      opacity: 0.95;
      text-align: center;
      margin-bottom: 12px;
    }

    .sidebar a {
      display: block;
      color: white;
      padding: 12px 20px;
      text-decoration: none;
      font-size: 16px;
      border-radius: 8px;
      margin: 6px 12px;
      transition: 0.2s;
    }

    .sidebar a:hover, .sidebar a.active {
      background-color: #004aad;
      text-decoration: none;
    }

    .sidebar .section-title {
      color: rgba(255,255,255,0.75);
      font-size: 12px;
      margin: 12px 18px 6px 18px;
      text-transform: uppercase;
      letter-spacing: 0.6px;
    }

    .logout-btn {
      background-color: #dc3545;
      border: none;
      width: 85%;
      margin: 18px auto;
      display: block;
      color: white;
      border-radius: 10px;
      font-weight: 500;
      padding: 8px 12px;
    }

    /* Main content */
    .main-content {
      margin-left: 270px;
      padding: 30px;
    }

    .dashboard-title {
      font-weight: 700;
      margin-bottom: 20px;
    }

    .card {
      border: none;
      border-radius: 15px;
      transition: all 0.3s ease;
      text-align: center;
      padding: 25px;
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .card i {
      font-size: 40px;
      margin-bottom: 15px;
    }

    footer {
      margin-top: 60px;
      text-align: center;
      color: #666;
      font-size: 14px;
    }

    .alert {
      transition: opacity 0.5s ease-in-out;
    }

    /* Quick Summary Cards */
    .summary-card {
      border-radius: 15px;
      color: #fff;
      padding: 20px;
    }
    .bg-room { background-color: #0d6efd; }
    .bg-hostel { background-color: #0dcaf0; }
    .bg-user { background-color: #198754; }
    .bg-booking { background-color: #ffc107; color: #000; }

    @media (max-width: 768px) {
      .sidebar { width: 200px; }
      .main-content { margin-left: 210px; padding: 18px; }
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h4><i class="bi bi-houses-fill me-2"></i>Roomies Admin Dashboard</h4>
  <div class="admin-name"> <?= htmlspecialchars($admin_name) ?></div>

  <div class="section-title">Management</div>
  <a href="rooms.php" class="<?= $current_page === 'rooms.php' ? 'active' : '' ?>"><i class="bi bi-door-closed me-2"></i>Rooms</a>
  <a href="hostels.php" class="<?= $current_page === 'hostels.php' ? 'active' : '' ?>"><i class="bi bi-building me-2"></i>Hostels</a>
  <a href="users.php" class="<?= $current_page === 'users.php' ? 'active' : '' ?>"><i class="bi bi-people me-2"></i>Users</a>
  <a href="bookings.php" class="<?= $current_page === 'bookings.php' ? 'active' : '' ?>"><i class="bi bi-calendar-check me-2"></i>Bookings</a>
  <a href="profile.php" class="<?= $current_page === 'profile.php' ? 'active' : '' ?>"><i class="bi bi-person-circle me-2"></i>Profile</a>
  <a href="update_profile.php" class="<?= $current_page === 'update_profile.php' ? 'active' : '' ?>"><i class="bi bi-pencil-square me-2"></i>Update Profile</a>

  <button onclick="window.location.href='../logout.php'" class="btn logout-btn">
    <i class="bi bi-box-arrow-right me-1"></i> Logout
  </button>
</div>

<!-- Main Content -->
<div class="main-content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="dashboard-title"> Welcome, <?= htmlspecialchars($admin_name) ?></h2>
    <div>
      <a href="../rooms.php" class="btn btn-outline-info me-2">🔍 Explore Rooms</a>
      <a href="../hostels.php" class="btn btn-outline-info me-2">🏨 Explore Hostels</a>
    </div>
  </div>

  <!--  Display messages -->
  <?php if (isset($_GET['msg'])): ?>
      <div class="alert alert-<?= htmlspecialchars($_GET['type'] ?? 'info') ?> text-center">
          <?= htmlspecialchars($_GET['msg']) ?>
      </div>
  <?php endif; ?>

  <!-- Quick Summary Section -->
  <div class="row text-center mb-5">
    <div class="col-md-3 mb-3">
      <div class="summary-card bg-room shadow-sm">
        <h5>Total Rooms</h5>
        <h2><?= $total_rooms ?></h2>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="summary-card bg-hostel shadow-sm">
        <h5>Total Hostels</h5>
        <h2><?= $total_hostels ?></h2>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="summary-card bg-user shadow-sm">
        <h5>Total Users</h5>
        <h2><?= $total_users ?></h2>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="summary-card bg-booking shadow-sm">
        <h5>Pending Bookings</h5>
        <h2><?= $pending_bookings ?></h2>
      </div>
    </div>
  </div>

  <!-- Main Dashboard Cards -->
  <div class="row g-4">
    <div class="col-md-3">
      <div class="card shadow-sm">
        <i class="bi bi-door-closed-fill text-primary"></i>
        <h5>Rooms</h5>
        <p>View and manage all rooms.</p>
        <a href="rooms.php" class="btn btn-primary btn-sm">View Rooms</a>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card shadow-sm">
        <i class="bi bi-building text-info"></i>
        <h5>Hostels</h5>
        <p>View and manage hostels.</p>
        <a href="hostels.php" class="btn btn-info text-white btn-sm">View Hostels</a>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card shadow-sm">
        <i class="bi bi-people-fill text-success"></i>
        <h5>Users</h5>
        <p>Manage registered Users.</p>
        <a href="users.php" class="btn btn-success btn-sm">View Users</a>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card shadow-sm">
        <i class="bi bi-calendar-check-fill text-warning"></i>
        <h5>Bookings</h5>
        <p>Check and approve bookings.</p>
        <a href="bookings.php" class="btn btn-warning text-dark btn-sm">Manage Bookings</a>
      </div>
    </div>
  </div>

  <footer>
    <p>© <?= date('Y') ?> Roomies Admin Panel — All rights reserved.</p>
  </footer>
</div>

<script>
  //  Auto-hide alert after 3s
  setTimeout(() => {
    const alert = document.querySelector('.alert');
    if (alert) {
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 500);
    }
  }, 3000);
</script>

</body>
</html>
