<?php    
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// Fetch all bookings
$sql = "SELECT * FROM bookings WHERE user_id = ? ORDER BY booking_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Fetch notifications
$notif_sql = "SELECT * FROM notifications WHERE user_id = ? AND user_type = 'user' ORDER BY created_at DESC";
$notif_stmt = $conn->prepare($notif_sql);
$notif_stmt->bind_param("i", $user_id);
$notif_stmt->execute();
$notif_result = $notif_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Bookings - Roomies</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    h2 { font-weight: 700; margin: 0; }
    .table thead { background-color: #343a40; color: #fff; }
    .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 0.85rem; text-transform: capitalize; }
    .status-pending { background-color: #ffc107; color: #000; }
    .status-approved { background-color: #28a745; color: #fff; }
    .status-cancelled { background-color: #dc3545; color: #fff; }
    .notif-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 15px; padding: 15px; }
    .item-img { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
    a.item-link { text-decoration: none; color: inherit; }
    .top-bar { margin-bottom: 20px; position: relative; display: flex; align-items: center; }
    .top-bar h2 { position: absolute; left: 50%; transform: translateX(-50%); }
  </style>
</head>
<body>

<div class="container my-5">

  <!-- Top bar: Back button left, heading centered -->
  <div class="top-bar">
      <a href="dashboard.php" class="btn btn-secondary">&larr; Back to Dashboard</a>
      <h2><i class="bi bi-journal-text"></i> My Bookings</h2>
  </div>

  <?php if (isset($_GET['msg'])): ?>
      <div class="alert alert-<?php echo ($_GET['type'] ?? '') === 'success' ? 'success' : 'danger'; ?> text-center">
        <?= htmlspecialchars($_GET['msg']) ?>
      </div>
  <?php endif; ?>

  <div class="table-responsive shadow-sm">
    <table class="table align-middle text-center">
      <thead>
        <tr>
          <th>ID</th>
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
              <td><?= htmlspecialchars($row['id']) ?></td>
              <td><?= ucfirst(htmlspecialchars($row['type'])) ?></td>
              <td>
                <?php 
                  $imageFile = !empty($row['item_image']) ? $row['item_image'] : 'no-image.jpg';
                  $imagePath = "assets/css/images/" . $imageFile;
                  $detailsPage = $row['type'] === 'room' ? 'room_details.php?id=' . $row['item_id'] 
                                                          : 'hostel_details.php?id=' . $row['item_id'];
                ?>
                <a href="<?= $detailsPage ?>" class="item-link">
                    <img src="<?= $imagePath ?>" class="item-img" alt="Item" 
                         onerror="this.onerror=null;this.src='assets/css/images/no-image.jpg';">
                    <br><?= htmlspecialchars($row['item_name']) ?>
                </a>
              </td>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td><?= htmlspecialchars($row['phone']) ?></td>
              <td><?= htmlspecialchars($row['checkin']) ?></td>
              <td><?= htmlspecialchars($row['checkout']) ?></td>
              <td><?= date("Y-m-d", strtotime($row['booking_date'])) ?></td>
              <td>
                <span class="status-badge status-<?= htmlspecialchars($row['status']) ?>">
                  <?= htmlspecialchars($row['status']) ?>
                </span>
              </td>
              <td>
                <a href="cancel_booking.php?id=<?= $row['id'] ?>" 
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Are you sure you want to cancel this booking?');">
                   Cancel
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="10" class="text-center text-muted py-4">No bookings yet.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Notifications -->
  <div class="mt-5">
    <h4><i class="bi bi-bell-fill text-warning"></i> Notifications</h4>
    <?php if ($notif_result->num_rows > 0): ?>
      <?php while ($notif = $notif_result->fetch_assoc()): ?>
        <div class="notif-card">
          <small class="text-muted float-end"><?= date("Y-m-d h:i A", strtotime($notif['created_at'])) ?></small>
          <strong><?= htmlspecialchars($notif['message']) ?></strong>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="alert alert-light border mt-3">No notifications available.</div>
    <?php endif; ?>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
