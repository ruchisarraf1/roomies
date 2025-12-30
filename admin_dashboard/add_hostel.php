<?php  
session_start();
include '../includes/db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name        = trim($_POST['name']);
    $location    = trim($_POST['location']);
    $type        = trim($_POST['type']);
    $price       = trim($_POST['price']);
    $facilities  = trim($_POST['facilities']);
    $description = trim($_POST['description']);

    //  Image upload
    $image_name = '';
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../assets/css/images/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $image_name = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $target_dir . $image_name;

        $image_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($image_type, $allowed)) {
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $msg = "<div class='alert alert-danger'> Failed to upload image!</div>";
            }
        } else {
            $msg = "<div class='alert alert-danger'> Only JPG, JPEG, PNG, GIF, WEBP are allowed!</div>";
        }
    }

    //  Insert hostel into database
    $query = "INSERT INTO hostels (name, location, type, price, facilities, description, image)
              VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssssss", $name, $location, $type, $price, $facilities, $description, $image_name);

    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success'> Hostel added successfully!</div>";
    } else {
        $msg = "<div class='alert alert-danger'> Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Hostel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <h2 class="mb-4 text-center">🏨 Add New Hostel</h2>
  <?= $msg ?>
  
  <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">

    <div class="mb-3">
      <label class="form-label">Hostel Name</label>
      <input type="text" name="name" class="form-control" placeholder="Hostel A1" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Location</label>
      <input type="text" name="location" class="form-control" placeholder="Birgunj" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Hostel Type</label>
      <input list="hostel_types" name="type" class="form-control" placeholder="Select or type new..." required>
      <datalist id="hostel_types">
        <?php
          $types = $conn->query("SELECT DISTINCT type FROM hostels ORDER BY type ASC");
          while ($row = $types->fetch_assoc()) {
              echo "<option value='{$row['type']}'>";
          }
        ?>
      </datalist>
    </div>

    <div class="mb-3">
      <label class="form-label">Price</label>
      <input type="text" name="price" class="form-control" placeholder="Rs. 5000 - Rs. 10000" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Facilities</label>
      <input type="text" name="facilities" class="form-control" placeholder="Wi-Fi, Meals, Laundry" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="4" placeholder="Enter short description..." required></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Hostel Image</label>
      <input type="file" name="image" class="form-control" accept="image/*" required>
    </div>

    <button type="submit" class="btn btn-primary">Add Hostel</button>
    <a href="hostels.php" class="btn btn-secondary">Back</a>
  </form>
</div>

</body>
</html>
