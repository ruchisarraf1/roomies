<?php   
session_start();
include '../includes/db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php?msg=Please login first&type=error");
    exit;
}

// Get filters safely
$location = trim($_GET['location'] ?? '');
$type = $_GET['type'] ?? '';
$price = $_GET['price'] ?? '';
$facilities = $_GET['facilities'] ?? [];

// Base query
$query = "SELECT * FROM hostels WHERE 1=1";

//  Filter by location
if ($location !== '') {
    $safe_location = mysqli_real_escape_string($conn, $location);
    $query .= " AND LOWER(location) LIKE LOWER('%$safe_location%')";
}

//  Corrected Type filter (from 'type' column)
if ($type !== '') {
    $safe_type = mysqli_real_escape_string($conn, $type);
    $query .= " AND LOWER(type) LIKE LOWER('%$safe_type%')";
}

//  Price filter
if ($price !== '') {
    $safe_price = (float)$price;
    $query .= " AND price <= $safe_price";
}

//  Facilities filter (multi-select)
if (!empty($facilities) && is_array($facilities)) {
    foreach ($facilities as $facility) {
        $safe_facility = mysqli_real_escape_string($conn, $facility);
        $query .= " AND facilities LIKE '%$safe_facility%'";
    }
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Explore Hostels | Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

  <style>
      body { background-color: #f8f9fa; }
      .container { margin-top: 30px; }
      .hostel-card { 
          border: none; 
          border-radius: 12px; 
          box-shadow: 0 3px 10px rgba(0,0,0,0.1); 
          transition: 0.3s; 
      }
      .hostel-card:hover { transform: translateY(-4px); }
      .hostel-image { 
          width: 100%; 
          height: 200px; 
          object-fit: cover; 
          border-radius: 12px 12px 0 0; 
      }
      .btn-dashboard { background: #6c757d; color: white; }
      .btn-manage { background: #0d6efd; color: white; }
      .btn-dashboard:hover, .btn-manage:hover { opacity: 0.85; }
  </style>
</head>
<body>

<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>🏨 Explore Hostels</h2>
      <div>
        <a href="hostels.php" class="btn btn-primary">Manage Hostels</a>
        <a href="index.php" class="btn btn-dashboard">Back to Dashboard</a>
      </div>
  </div>

  <!--  Filter Bar -->
  <form method="GET" class="row g-3 mb-4">
      <div class="col-md-3">
          <input type="text" name="location" class="form-control" placeholder="Choose Location" 
                 value="<?= htmlspecialchars($location) ?>">
      </div>

      <div class="col-md-2">
          <select name="type" class="form-select">
              <option value="">Hostel Type</option>
              <option value="Boys" <?= $type=='Boys'?'selected':'' ?>>Boys Hostel</option>
              <option value="Girls" <?= $type=='Girls'?'selected':'' ?>>Girls Hostel</option>
              <option value="Mixed" <?= $type=='Mixed'?'selected':'' ?>>Mixed Hostel</option>
              <option value="Budget" <?= $type=='Budget'?'selected':'' ?>>Budget Hostel</option>
              <option value="Student" <?= $type=='Student'?'selected':'' ?>>Student Hostel</option>
          </select>
      </div>

      <div class="col-md-2">
          <select name="price" class="form-select">
              <option value="">Price Range</option>
              <option value="5000" <?= $price=='5000'?'selected':'' ?>>Below Rs.5,000</option>
              <option value="10000" <?= $price=='10000'?'selected':'' ?>>Below Rs.10,000</option>
              <option value="20000" <?= $price=='20000'?'selected':'' ?>>Below Rs.20,000</option>
          </select>
      </div>

      <div class="col-md-3">
          <select name="facilities[]" class="form-select facilities-select" multiple>
              <?php 
              $facility_options = ['Wi-Fi','AC','Laundry',];
              foreach ($facility_options as $opt) {
                  $selected = (is_array($facilities) && in_array($opt, $facilities)) ? 'selected' : '';
                  echo "<option value='$opt' $selected>$opt</option>";
              }
              ?>
          </select>
      </div>

      <div class="col-md-2 text-end">
          <button type="submit" class="btn btn-primary">Apply</button>
          <a href="explore_hostels.php" class="btn btn-secondary">Reset</a>
      </div>
  </form>

  <!--  Hostels List -->
  <div class="row g-4">
      <?php if (mysqli_num_rows($result) > 0): ?>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <div class="col-md-4">
                  <div class="card hostel-card">
                      <img src="../assets/css/images/<?= htmlspecialchars($row['image']) ?>" 
                           class="hostel-image" alt="<?= htmlspecialchars($row['name']) ?>">
                      <div class="card-body">
                          <h5><?= htmlspecialchars($row['name']) ?></h5>
                          <p class="text-muted mb-1"><?= htmlspecialchars($row['location']) ?></p>
                          <p><strong>Rs. <?= number_format($row['price']) ?>/month</strong></p>
                          <!--  Removed blue badge -->
                          <small class="text-muted"><?= htmlspecialchars($row['facilities']) ?></small>
                          <a href="hostel_details_admin.php?id=<?= $row['id'] ?>" class="btn btn-primary w-100 mt-2">View Details</a>
                      </div>
                  </div>
              </div>
          <?php endwhile; ?>
      <?php else: ?>
          <p class="text-center">No hostels found.</p>
      <?php endif; ?>
  </div>
</div>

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
