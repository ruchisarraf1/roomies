<?php 
session_start();
include("../includes/db_connect.php");
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../admin_login.php");
    exit();
}

//  Fetch all bookings
$sql = "SELECT * FROM bookings ORDER BY booking_date DESC";
$result = $conn->query($sql);

//  Fetch notifications
$notif_sql = "SELECT * FROM notifications WHERE user_type = 'admin' ORDER BY created_at DESC";
$notif_result = $conn->query($notif_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manage Bookings - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    h2 { font-weight: 700; margin: 0; }
    .table-wrapper {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      padding: 20px;
    }
    .table thead {
      background-color: #212529;
      color: #fff;
      text-align: center;
    }
    .table tbody td {
      vertical-align: middle;
      text-align: center;
    }
    .booking-img {
      width: 70px;
      height: 70px;
      object-fit: cover;
      border-radius: 8px;
      box-shadow: 0 0 4px rgba(0,0,0,0.15);
    }
    .status-badge {
      padding: 5px 12px;
      border-radius: 20px;
      font-size: 0.85rem;
      text-transform: capitalize;
    }
    .status-pending { background-color: #ffc107; color: #000; }
    .status-approved { background-color: #28a745; color: #fff; }
    .status-cancelled { background-color: #dc3545; color: #fff; }
    .status-rejected { background-color: #6c757d; color: #fff; }
    .action-buttons {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 6px;
    }
    .notif-card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 1px 5px rgba(0,0,0,0.1);
      margin-bottom: 10px;
      padding: 10px 15px;
    }
    /* Top bar: flex container for button and heading */
    .top-bar {
      display: flex;
      align-items: center;
      position: relative;
      margin-bottom: 20px;
    }
    .top-bar h2 {
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
    }
  </style>
</head>
<body>

<div class="container my-5">

  <!-- Top bar: Back button left, heading centered -->
  <div class="top-bar">
    <a href="index.php" class="btn btn-secondary">&larr; Back to Dashboard</a>
    <h2><i class="bi bi-calendar2-check text-primary"></i> Manage Bookings</h2>
  </div>

  <?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-<?php echo ($_GET['type'] ?? '') === 'success' ? 'success' : 'danger'; ?> text-center">
      <?= htmlspecialchars($_GET['msg']) ?>
    </div>
  <?php endif; ?>

  <div class="table-wrapper mb-4">
    <div class="table-responsive">
      <table class="table align-middle table-bordered">
        <thead>
          <tr>
            <th>ID</th>
            <th>User ID</th>
            <th>Type</th>
            <th>Item (with Image)</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Check-in</th>
            <th>Check-out</th>
            <th>Booking Date</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['user_id'] ?></td>
                <td><?= ucfirst($row['type']) ?></td>
                <td>
                  <?php if (!empty($row['item_image'])): ?>
                    <img src="../assets/css/images/<?= htmlspecialchars($row['item_image']) ?>" class="booking-img" alt="">
                  <?php else: ?>
                    <img src="../assets/img/no-image.png" class="booking-img" alt="No image">
                  <?php endif; ?>
                  <br><small><?= htmlspecialchars($row['item_name']) ?></small>
                </td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td><?= htmlspecialchars($row['checkin']) ?></td>
                <td><?= htmlspecialchars($row['checkout']) ?></td>
                <td><?= htmlspecialchars($row['booking_date']) ?></td>
                <td>
                  <span class="status-badge status-<?= htmlspecialchars($row['status']) ?>">
                    <?= ucfirst($row['status']) ?>
                  </span>
                </td>
                <td>
                  <div class="action-buttons">
                    <?php if ($row['status'] == 'pending'): ?>
                      <a href="update_booking_status.php?action=approve&id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Approve</a>
                      <a href="update_booking_status.php?action=reject&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm text-white">Reject</a>
                    <?php else: ?>
                      <span class="text-muted small">No actions</span>
                    <?php endif; ?>
                    <a href="update_booking_status.php?action=delete&id=<?= $row['id'] ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this booking permanently?');">
                      Delete
                    </a>
                  </div>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="11" class="text-center text-muted py-4">
                No bookings found.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <h4 class="mb-3"><i class="bi bi-bell-fill text-warning"></i> Notifications</h4>
  <?php if ($notif_result->num_rows > 0): ?>
    <?php while ($notif = $notif_result->fetch_assoc()): ?>
      <div class="notif-card">
        <small class="float-end text-muted"><?= date("M d, Y h:i A", strtotime($notif['created_at'])) ?></small>
        <?= htmlspecialchars($notif['message']) ?>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <div class="alert alert-light border">No notifications yet.</div>
  <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
