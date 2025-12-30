<?php 
session_start();
include '../includes/db_connect.php';

// Only admin access
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php?msg=Please login first&type=error");
    exit;
}

// --- Filters ---
$location = $_GET['location'] ?? '';
$type = $_GET['room_type'] ?? '';
$price = $_GET['price'] ?? '';
$facilities = $_GET['facilities'] ?? []; // multiple selection

// --- Get dynamic dropdown data ---
$locationQuery = mysqli_query($conn, "SELECT DISTINCT location FROM rooms ORDER BY location ASC");
$facilitiesList = ['Wi-Fi', 'AC', 'Parking', 'Kitchen', 'Laundry', 'TV'];

// --- Build Query ---
$query = "SELECT * FROM rooms WHERE 1=1";

if (!empty($location)) {
    $safeLoc = mysqli_real_escape_string($conn, $location);
    $query .= " AND location = '$safeLoc'";
}
if (!empty($type)) {
    $safeType = mysqli_real_escape_string($conn, $type);
    $query .= " AND name LIKE '%$safeType%'";
}
if (!empty($price)) {
    $query .= " AND price <= " . (float)$price;
}
if (!empty($facilities)) {
    foreach ($facilities as $f) {
        $safeF = mysqli_real_escape_string($conn, $f);
        $query .= " AND facilities LIKE '%$safeF%'";
    }
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Explore Rooms | Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
body { background-color: #f8f9fa; }
.container { margin-top: 30px; }
.card-item { border: none; border-radius: 12px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); transition: 0.3s; }
.card-item:hover { transform: translateY(-4px); }
.room-image { width: 100%; height: 200px; object-fit: cover; border-radius: 12px 12px 0 0; }
.btn-dashboard { background: #6c757d; color: white; }
.btn-manage { background: #0d6efd; color: white; }
.btn-dashboard:hover, .btn-manage:hover { opacity: 0.85; }
.select2-container--default .select2-selection--multiple {
  border-radius: 6px;
  border: 1px solid #ced4da;
  padding: 3px;
}
</style>
</head>
<body>

<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>🏠 Explore Rooms</h2>
      <div>
        <a href="rooms.php" class="btn btn-primary">Manage Rooms</a>
        <a href="index.php" class="btn btn-dashboard">Back to Dashboard</a>
      </div>
  </div>

  <!-- Filters -->
  <form method="GET" class="row g-3 mb-4">
      <!-- Location Dropdown -->
      <div class="col-md-3">
          <select name="location" class="form-select">
              <option value="">Select Location</option>
              <?php while($loc = mysqli_fetch_assoc($locationQuery)): ?>
                <option value="<?= $loc['location'] ?>" <?= ($location==$loc['location'])?'selected':'' ?>>
                  <?= htmlspecialchars($loc['location']) ?>
                </option>
              <?php endwhile; ?>
          </select>
      </div>

      <!-- Type -->
      <div class="col-md-2">
          <select name="room_type" class="form-select">
              <option value="">Room Type</option>
              <option value="Single" <?= $type=='Single'?'selected':'' ?>>Single</option>
              <option value="Double" <?= $type=='Double'?'selected':'' ?>>Double</option>
              <option value="Flat" <?= $type=='Flat'?'selected':'' ?>>Flat</option>
          </select>
      </div>

      <!-- Price -->
      <div class="col-md-2">
          <select name="price" class="form-select">
              <option value="">Price Range</option>
              <option value="5000" <?= $price=='5000'?'selected':'' ?>>Below Rs.5,000</option>
              <option value="10000" <?= $price=='10000'?'selected':'' ?>>Below Rs.10,000</option>
              <option value="20000" <?= $price=='20000'?'selected':'' ?>>Below Rs.20,000</option>
          </select>
      </div>

      <!-- Facilities Multi Select -->
      <div class="col-md-3">
          <select name="facilities[]" class="form-select facilities-select" multiple>
              <?php foreach ($facilitiesList as $f): ?>
                  <option value="<?= $f ?>" <?= in_array($f, $facilities)?'selected':'' ?>><?= $f ?></option>
              <?php endforeach; ?>
          </select>
      </div>

      <!-- Apply/Reset -->
      <div class="col-md-2 text-end">
          <button type="submit" class="btn btn-primary">Apply</button>
          <a href="explore_rooms.php" class="btn btn-secondary">Reset</a>
      </div>
  </form>

  <!-- Rooms List -->
  <div class="row g-4">
      <?php if (mysqli_num_rows($result) > 0): ?>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <div class="col-md-4">
                  <div class="card card-item">
                      <img src="../assets/css/images/<?= htmlspecialchars($row['image']) ?>" class="room-image" alt="<?= htmlspecialchars($row['name']) ?>">
                      <div class="card-body">
                          <h5><?= htmlspecialchars($row['name']) ?></h5>
                          <p><?= htmlspecialchars($row['location']) ?></p>
                          <p><strong>Rs. <?= number_format($row['price']) ?>/month</strong></p>
                          <a href="room_details_admin.php?id=<?= $row['id'] ?>" class="btn btn-primary w-100">View Details</a>
                      </div>
                  </div>
              </div>
          <?php endwhile; ?>
      <?php else: ?>
          <p class="text-center text-muted">No rooms found.</p>
      <?php endif; ?>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('.facilities-select').select2({
        placeholder: "Select Facilities",
        allowClear: true,
        width: '100%'
    });
});
</script>
</body>
</html>
