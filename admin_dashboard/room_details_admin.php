<?php
session_start();
include '../includes/db_connect.php';

// Only for admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php?msg=Please login first&type=error");
    exit;
}

$room_id = $_GET['id'] ?? '';
if (empty($room_id)) {
    header("Location: explore_rooms.php");
    exit;
}

$query = "SELECT * FROM rooms WHERE id = '$room_id'";
$result = mysqli_query($conn, $query);
$room = mysqli_fetch_assoc($result);
if (!$room) {
    die("Room not found!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($room['name']) ?> | Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
      body { background-color: #f8f9fa; }
      .container { margin-top: 40px; }
      .room-image { width: 100%; border-radius: 10px; object-fit: cover; }
      .card { border: none; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-radius: 12px; padding: 20px; }
      .btn-back { background-color: #6c757d; color: white; }
      .btn-manage { background-color: #0d6efd; color: white; }
      .btn-back:hover, .btn-manage:hover { opacity: 0.85; }
  </style>
</head>
<body>

<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-4">
      <h2><?= htmlspecialchars($room['name']) ?></h2>
      <div>
        <a href="explore_rooms.php" class="btn btn-back me-2">← Back to Explore</a>
        <a href="rooms.php" class="btn btn-manage">Manage Rooms</a>
      </div>
  </div>

  <div class="card p-4">
      <div class="row g-4 align-items-start">
          <div class="col-md-6">
              <img src="../assets/css/images/<?= htmlspecialchars($room['image']) ?>" alt="<?= htmlspecialchars($room['name']) ?>" class="room-image">
          </div>
          <div class="col-md-6">
              <h4><?= htmlspecialchars($room['name']) ?></h4>
              <p><strong>Location:</strong> <?= htmlspecialchars($room['location']) ?></p>
              <p><strong>Price:</strong> Rs. <?= number_format($room['price']) ?>/month</p>
              <p><strong>Facilities:</strong> <?= htmlspecialchars($room['facilities']) ?></p>
              <p><strong>Description:</strong> <?= htmlspecialchars($room['description']) ?></p>
          </div>
      </div>
  </div>
</div>

</body>
</html>
