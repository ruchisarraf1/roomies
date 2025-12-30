<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'User';

//  Fetch summary counts
$totalBookings = $pending = $approved = $notifications = 0;

// Total Bookings
$sql = "SELECT COUNT(*) AS total FROM bookings WHERE user_id = $user_id";
$result = mysqli_query($conn, $sql);
if ($row = mysqli_fetch_assoc($result)) $totalBookings = $row['total'];

// Pending
$sql = "SELECT COUNT(*) AS total FROM bookings WHERE user_id = $user_id AND status = 'pending'";
$result = mysqli_query($conn, $sql);
if ($row = mysqli_fetch_assoc($result)) $pending = $row['total'];

// Approved
$sql = "SELECT COUNT(*) AS total FROM bookings WHERE user_id = $user_id AND status = 'approved'";
$result = mysqli_query($conn, $sql);
if ($row = mysqli_fetch_assoc($result)) $approved = $row['total'];

// Notifications
$sql = "SELECT COUNT(*) AS total FROM notifications WHERE user_id = $user_id";
$result = mysqli_query($conn, $sql);
if ($row = mysqli_fetch_assoc($result)) $notifications = $row['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | Roomies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fc;
        }
        .sidebar {
            background: #0066ff;
            min-height: 100vh;
            color: white;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px 20px;
            border-radius: 10px;
            margin-bottom: 5px;
        }
        .sidebar a:hover {
            background: #004bcc;
        }
        .summary-card {
            color: white;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        .card-box {
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform .2s;
        }
        .card-box:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-4">
            <h4 class="mb-4"><i class="bi bi-house-door"></i> Roomies User Dashboard</h4>
            <p> <?php echo htmlspecialchars($username); ?></p>
            <a href="rooms.php"><i class="bi bi-door-open"></i> View Rooms</a>
            <a href="hostels.php"><i class="bi bi-building"></i> View Hostels</a>
            <a href="bookings.php"><i class="bi bi-calendar-check"></i> My Bookings</a>
            <a href="profile.php"><i class="bi bi-person-circle"></i> Profile Settings</a>
            <a href="update_profile.php"><i class="bi bi-pencil-square"></i> Update Profile</a>
            <a href="logout.php" class="btn btn-danger w-100 mt-3"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3> Welcome, <?php echo htmlspecialchars($username); ?></h3>
                <a href="index.php" class="btn btn-primary"><i class="bi bi-house"></i> Visit Home</a>
            </div>

            <!-- Quick Summary -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="summary-card" style="background:#0066ff;">
                        <i class="bi bi-list-task fs-2"></i>
                        <h5 class="mt-2"><?php echo $totalBookings; ?></h5>
                        <p>Total Bookings</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="summary-card" style="background:#ffcc00;">
                        <i class="bi bi-hourglass-split fs-2"></i>
                        <h5 class="mt-2"><?php echo $pending; ?></h5>
                        <p>Pending</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="summary-card" style="background:#28a745;">
                        <i class="bi bi-check-circle fs-2"></i>
                        <h5 class="mt-2"><?php echo $approved; ?></h5>
                        <p>Approved</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="summary-card" style="background:#dc3545;">
                        <i class="bi bi-bell fs-2"></i>
                        <h5 class="mt-2"><?php echo $notifications; ?></h5>
                        <p>Notifications</p>
                    </div>
                </div>
            </div>

            <!-- Main Dashboard Cards -->
            <div class="row g-4 text-center">
                <div class="col-md-3">
                    <div class="card-box bg-white p-4">
                        <i class="bi bi-door-open fs-1 text-primary"></i>
                        <h5 class="mt-2">Rooms</h5>
                        <p>Explore available rooms.</p>
                        <a href="rooms.php" class="btn btn-primary btn-sm">View Rooms</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-box bg-white p-4">
                        <i class="bi bi-building fs-1 text-info"></i>
                        <h5 class="mt-2">Hostels</h5>
                        <p>Browse hostel listings.</p>
                        <a href="hostels.php" class="btn btn-info btn-sm text-white">View Hostels</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-box bg-white p-4">
                        <i class="bi bi-calendar-check fs-1 text-warning"></i>
                        <h5 class="mt-2">Bookings</h5>
                        <p>Check your reservations.</p>
                        <a href="bookings.php" class="btn btn-warning btn-sm text-dark">Manage Bookings</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-box bg-white p-4">
                        <i class="bi bi-person-circle fs-1 text-success"></i>
                        <h5 class="mt-2">Profile</h5>
                        <p>Update your info.</p>
                        <a href="profile.php" class="btn btn-success btn-sm">Update</a>
                    </div>
                </div>
            </div>

            <footer class="text-center mt-4">
                <p class="text-muted">&copy; 2025 Roomies | All rights reserved.</p>
            </footer>
        </div>
    </div>
</div>
</body>
</html>
