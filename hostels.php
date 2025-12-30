<?php  
session_start();
include 'includes/db_connect.php';

$isLoggedIn = isset($_SESSION['user_id']);

//  Handle Filters
$locationFilter = $_GET['location'] ?? '';
$typeFilter = $_GET['type'] ?? '';
$priceFilter = $_GET['price'] ?? '';
$facilityFilter = $_GET['facility'] ?? [];

// Ensure it's always an array
if (!is_array($facilityFilter)) {
    $facilityFilter = [$facilityFilter];
}

//  Base Query
$query = "SELECT * FROM hostels WHERE 1";

//  Apply Filters Dynamically
if (!empty($locationFilter)) {
    $query .= " AND location = '" . mysqli_real_escape_string($conn, $locationFilter) . "'";
}
if (!empty($typeFilter)) {
    $query .= " AND type = '" . mysqli_real_escape_string($conn, $typeFilter) . "'";
}
if (!empty($priceFilter)) {
    if ($priceFilter == 'below10') {
        $query .= " AND price < 10000";
    } elseif ($priceFilter == '10to20') {
        $query .= " AND price BETWEEN 10000 AND 20000";
    } elseif ($priceFilter == 'above20') {
        $query .= " AND price > 20000";
    }
}
if (!empty($facilityFilter)) {
    $facilityConditions = [];
    foreach ($facilityFilter as $f) {
        $facilityConditions[] = "facilities LIKE '%" . mysqli_real_escape_string($conn, $f) . "%'";
    }
    $query .= " AND (" . implode(" OR ", $facilityConditions) . ")";
}

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Available Hostels - Roomies</title>

<!-- ✅ Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- ✅ Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
body { background-color: #f8f9fa; }
.btn { border-radius: 8px; }

h2 {
  font-weight: 600;
}

.hostel-img {
  height: 250px;
  width: 100%;
  object-fit: cover;
  border-bottom: 1px solid #eee;
}

.card {
  border-radius: 14px;
  overflow: hidden;
  transition: all 0.3s ease;
  border: none;
}
.card:hover {
  transform: translateY(-5px);
}

.card-body {
  padding: 18px;
}

/* ✅ Facilities box styling */
.select2-container .select2-selection--multiple {
    min-height: 38px !important;
    border: 1px solid #ced4da !important;
    border-radius: 6px !important;
    padding: 3px 6px !important;
}

/* ✅ Gray subtle tags (no blue) */
.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #e9ecef !important;
    border: none !important;
    color: #333 !important;
    padding: 2px 8px !important;
    margin-top: 5px !important;
    border-radius: 4px !important;
    font-size: 14px;
}

/* Remove blue highlight */
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    color: #555 !important;
    margin-right: 4px !important;
}

/* Dropdown hover effect */
.select2-container--default .select2-results__option--highlighted[aria-selected] {
    background-color: #f1f1f1 !important;
    color: #000 !important;
}

/* Search / Filter Row Styling */
form.row {
  background: #fff;
  padding: 15px 10px;
  border-radius: 12px;
  margin-bottom: 25px;
}
</style>
</head>

<body>

<div class="container mt-4">
    <div class="row align-items-center mb-3">
        <div class="col-md-4">
            <?php if ($isLoggedIn): ?>
                <a href="dashboard.php" class="btn btn-primary">&larr; Dashboard</a>
                <a href="index.php" class="btn btn-outline-secondary">🏠 Home</a>
            <?php else: ?>
                <a href="index.php" class="btn btn-secondary">&larr; Home</a>
            <?php endif; ?>
        </div>
        <div class="col-md-4 text-center">
            <h2>🏨 Explore Hostels</h2>
        </div>
        <div class="col-md-4"></div>
    </div>

    <!--  Filter Form -->
    <form method="GET" class="row justify-content-center g-2 mb-4">
        <div class="col-md-2">
            <select name="location" class="form-select">
                <option value="">Select Location</option>
                <?php
                $locations = ["Kathmandu", "Pokhara", "Lalitpur", "Chitwan", "Butwal", "Dharan"];
                foreach ($locations as $loc) {
                    $selected = ($locationFilter == $loc) ? 'selected' : '';
                    echo "<option value='$loc' $selected>$loc</option>";
                }
                ?>
            </select>
        </div>

        <div class="col-md-2">
            <select name="type" class="form-select">
                <option value="">Hostel Type</option>
                <?php
                $types = ["Boys Hostel", "Girls Hostel", "Mixed Hostel", "Budget Hostel", "Student Hostel", "Affordable Hostel"];
                foreach ($types as $t) {
                    $selected = ($typeFilter == $t) ? 'selected' : '';
                    echo "<option value='$t' $selected>$t</option>";
                }
                ?>
            </select>
        </div>

        <div class="col-md-2">
            <select name="price" class="form-select">
                <option value="">Price Range</option>
                <option value="below10" <?= $priceFilter=='below10'?'selected':'' ?>>Below Rs10,000</option>
                <option value="10to20" <?= $priceFilter=='10to20'?'selected':'' ?>>Rs10,000 - Rs20,000</option>
                <option value="above20" <?= $priceFilter=='above20'?'selected':'' ?>>Above Rs20,000</option>
            </select>
        </div>

        <div class="col-md-3">
            <select name="facility[]" class="form-select select2" multiple="multiple" data-placeholder="Facilities">
                <?php 
                $facilities = ["Wi-Fi", "Meals", "Laundry", "Parking", "Security", "CCTV", "24hr Water"];
                foreach ($facilities as $f) {
                    $selected = in_array($f, $facilityFilter) ? 'selected' : '';
                    echo "<option value='$f' $selected>$f</option>";
                }
                ?>
            </select>
        </div>

        <div class="col-md-2 d-flex">
            <button type="submit" class="btn btn-primary me-2">Apply</button>
            <a href="hostels.php" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <!--  Hostels Display -->
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php
        if ($result->num_rows > 0) {
            while ($hostel = $result->fetch_assoc()) {
                $image = !empty($hostel['image']) ? 'assets/css/images/' . htmlspecialchars($hostel['image']) : 'assets/css/images/no-image.png';
                echo '
                <div class="col">
                    <div class="card">
                        <img src="' . $image . '" class="card-img-top hostel-img" alt="' . htmlspecialchars($hostel['name']) . '">
                        <div class="card-body">
                            <h5 class="card-title">' . htmlspecialchars($hostel['name']) . '</h5>
                            <p class="text-muted mb-1"><i class="bi bi-geo-alt"></i> ' . htmlspecialchars($hostel['location']) . '</p>
                            <p class="fw-semibold text-dark">Rs' . number_format($hostel['price']) . ' / month</p>
                            <p class="small mb-2"><strong>Facilities:</strong> ' . htmlspecialchars($hostel['facilities']) . '</p>
                            <a href="hostel_details.php?id=' . (int)$hostel['id'] . '" class="btn btn-primary w-100">View Details</a>
                        </div>
                    </div>
                </div>
                ';
            }
        } else {
            echo "<p class='text-center text-muted mt-4'>No hostels found matching your filters.</p>";
        }
        ?>
    </div>
</div>

<!--  Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Facilities",
        allowClear: true,
        width: '100%'
    });
});
</script>

</body>
</html>
