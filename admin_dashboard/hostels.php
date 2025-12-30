<?php   
session_start();
include '../includes/db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM hostels ORDER BY id DESC");
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Hostels | Roomies Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body {
    background-color: #f8f9fa;
  }
  .hostel-img {
    width: 100px;
    height: 70px;
    object-fit: cover;
    border-radius: 8px;
  }
  .page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
  }
</style>
</head>
<body>

<div class="container py-5">
  <!--  Page Header -->
  <div class="page-header">
    <h2 class="fw-bold mb-0">🏨 Manage Hostels</h2>
    <div>
      <a href="index.php" class="btn btn-outline-secondary me-2">← Back to Dashboard</a>
      <a href="add_hostel.php" class="btn btn-primary">+ Add Hostel</a>
    </div>
  </div>

  <!--  Alerts -->
  <?php if ($msg == 'updated'): ?>
    <div class="alert alert-success"> Hostel updated successfully!</div>
  <?php elseif ($msg == 'deleted'): ?>
    <div class="alert alert-danger"> Hostel deleted!</div>
  <?php endif; ?>

  <!--  Table -->
  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle shadow-sm">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Image</th>
          <th>Name</th>
          <th>Location</th>
          <th>Type</th> <!--  Added Hostel Type column -->
          <th>Price</th>
          <th>Facilities</th>
          <th>Description</th>
          <th width="120">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($result) > 0): ?>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <?php 
              $imagePath = !empty($row['image']) 
                            ? "../assets/css/images/{$row['image']}" 
                            : "../assets/css/images/no-image.png";
            ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><img src="<?= $imagePath ?>" class="hostel-img" alt="Hostel Image"></td>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td><?= htmlspecialchars($row['location']) ?></td>
              <td><?= htmlspecialchars($row['type'] ?? 'N/A') ?></td> <!--  Show hostel type -->
              <td>Rs. <?= number_format($row['price']) ?></td>
              <td><?= htmlspecialchars($row['facilities']) ?></td>
              <td><?= htmlspecialchars($row['description']) ?></td>
              <td>
                <a href="edit_hostel.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning mb-1">Edit</a>
                <a href="delete_hostel.php?id=<?= $row['id'] ?>" 
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Are you sure to delete this hostel?')">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="9" class="text-center text-muted py-4">No hostels found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
