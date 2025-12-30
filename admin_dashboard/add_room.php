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
    $type        = ucwords(trim($_POST['type'])); //  added room type with auto capitalization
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
                $msg = "<div class='alert alert-danger text-center'> Failed to upload image!</div>";
            }
        } else {
            $msg = "<div class='alert alert-danger text-center'> Only JPG, JPEG, PNG, GIF, WEBP are allowed!</div>";
        }
    }

    //  Insert room
    $query = "INSERT INTO rooms (name, location, type, price, facilities, description, image)
              VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssssss", $name, $location, $type, $price, $facilities, $description, $image_name);

    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success text-center'> Room added successfully!</div>";
    } else {
        $msg = "<div class='alert alert-danger text-center'> Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Room</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
  background-color: #f8f9fa;
}
.card {
  border-radius: 12px;
}
.alert {
  transition: opacity 0.5s ease-in-out;
}
</style>
</head>
<body class="bg-light">

<div class="container py-5">
  <h2 class="mb-4 text-center">🛏️ Add New Room</h2>
  <?= $msg ?>

  <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">

    <!-- Room Name -->
    <div class="mb-3">
      <label class="form-label">Room Name</label>
      <input type="text" name="name" class="form-control" placeholder="Room A1 / Deluxe Room" required>
    </div>
     
    <!-- Location -->
    <div class="mb-3">
      <label class="form-label">Location</label>
      <input type="text" name="location" class="form-control" placeholder="Birgunj" required>
    </div>

    <!--  Room Type (datalist + dynamic types) -->
    <div class="mb-3">
      <label class="form-label">Room Type</label>
      <?php
      $types_result = mysqli_query($conn, "SELECT DISTINCT type FROM rooms WHERE type IS NOT NULL AND type != ''");
      ?>
      <input list="roomTypes" name="type" class="form-control" 
             placeholder="Select or type new room type" required>
      <datalist id="roomTypes">
        <?php while ($type_row = mysqli_fetch_assoc($types_result)): ?>
          <option value="<?= htmlspecialchars($type_row['type']) ?>">
        <?php endwhile; ?>
      </datalist>
    </div>

    <!-- Price -->
    <div class="mb-3">
      <label class="form-label">Price (Rs.)</label>
      <input type="text" name="price" class="form-control" placeholder="5000" required>
    </div>

    <!-- Facilities -->
    <div class="mb-3">
      <label class="form-label">Facilities</label>
      <input type="text" name="facilities" class="form-control" placeholder="Wi-Fi, AC, Meals" required>
    </div>

    <!-- Description -->
    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="4" placeholder="Enter short description..." required></textarea>
    </div>

    <!-- Image -->
    <div class="mb-3">
      <label class="form-label">Room Image</label>
      <input type="file" name="image" class="form-control" accept="image/*" required>
    </div>

    <!-- Buttons -->
    <div class="d-flex justify-content-between">
      <button type="submit" class="btn btn-primary">Add Room</button>
      <a href="rooms.php" class="btn btn-secondary">Back</a>
    </div>
  </form>
</div>

<script>
//  Auto-hide success message after 3 seconds
setTimeout(() => {
    const alert = document.querySelector('.alert-success');
    if (alert) {
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
    }
}, 3000);
</script>

</body>
</html>
