<?php  
session_start();
include '../includes/db_connect.php';

//  Verify admin session
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

//  Validate hostel ID
$id = $_GET['id'] ?? '';
if (empty($id) || !is_numeric($id)) {
    header("Location: hostels.php?msg=Invalid+Hostel+ID&type=error");
    exit;
}

// Fetch current hostel data
$result = mysqli_query($conn, "SELECT * FROM hostels WHERE id='$id'");
$hostel = mysqli_fetch_assoc($result);
if (!$hostel) {
    die("<div class='alert alert-danger text-center py-3'> Hostel not found!</div>");
}

$msg = '';

//  Show success message after redirect
if (isset($_GET['msg']) && $_GET['msg'] === 'updated') {
    $msg = "<div class='alert alert-success text-center'> Hostel updated successfully!</div>";
}

//  Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = mysqli_real_escape_string($conn, trim($_POST['name']));
    $location    = mysqli_real_escape_string($conn, trim($_POST['location']));
    $type        = ucwords(trim(mysqli_real_escape_string($conn, $_POST['type']))); // auto capitalize
    $price       = mysqli_real_escape_string($conn, trim($_POST['price']));
    $facilities  = mysqli_real_escape_string($conn, trim($_POST['facilities']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));

    // Keep old image by default
    $image_name = $hostel['image'];

    //  Handle new image upload
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../assets/css/images/";
        $image_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($image_ext, $allowed_ext)) {
            $new_image_name = time() . '_' . basename($_FILES['image']['name']);
            $target_file = $target_dir . $new_image_name;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                // Delete old image safely
                if (!empty($hostel['image']) && file_exists($target_dir . $hostel['image'])) {
                    unlink($target_dir . $hostel['image']);
                }
                $image_name = $new_image_name;
            } else {
                $msg = "<div class='alert alert-warning text-center'> Image upload failed. Keeping old image.</div>";
            }
        } else {
            $msg = "<div class='alert alert-warning text-center'> Invalid image format. Allowed: JPG, PNG, GIF, WEBP.</div>";
        }
    }

    //  Update database
    $update_query = "UPDATE hostels SET 
                        name='$name',
                        location='$location',
                        type='$type',
                        price='$price',
                        facilities='$facilities',
                        description='$description',
                        image='$image_name'
                     WHERE id='$id'";

    if (mysqli_query($conn, $update_query)) {
        header("Location: edit_hostel.php?id=$id&msg=updated");
        exit;
    } else {
        $msg = "<div class='alert alert-danger text-center'>❌ Error updating hostel. Please try again.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Hostel | Roomies Admin</title>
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
<body>

<div class="container py-5">
  <h2 class="mb-4 text-center"> Edit Hostel</h2>
  <?= $msg ?>

  <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
    <!-- Hostel Name -->
    <div class="mb-3">
      <label class="form-label">Hostel Name</label>
      <input type="text" name="name" class="form-control" 
             value="<?= htmlspecialchars($hostel['name']) ?>" required>
    </div>

    <!-- Location -->
    <div class="mb-3">
      <label class="form-label">Location</label>
      <input type="text" name="location" class="form-control" 
             value="<?= htmlspecialchars($hostel['location']) ?>" required>
    </div>

    <!-- Hostel Type -->
    <div class="mb-3">
      <label class="form-label">Hostel Type</label>
      <?php
        $types_result = mysqli_query($conn, "SELECT DISTINCT type FROM hostels WHERE type IS NOT NULL AND type != '' ORDER BY type ASC");
      ?>
      <input list="hostelTypes" name="type" class="form-control" 
             value="<?= htmlspecialchars($hostel['type']) ?>" 
             placeholder="Select or type hostel type" required>
      <datalist id="hostelTypes">
        <?php while ($type_row = mysqli_fetch_assoc($types_result)): ?>
          <option value="<?= htmlspecialchars($type_row['type']) ?>">
        <?php endwhile; ?>
      </datalist>
    </div>

    <!-- Price -->
    <div class="mb-3">
      <label class="form-label">Price (Rs.)</label>
      <input type="number" name="price" class="form-control" 
             value="<?= htmlspecialchars($hostel['price']) ?>" required>
    </div>

    <!-- Facilities -->
    <div class="mb-3">
      <label class="form-label">Facilities</label>
      <input type="text" name="facilities" class="form-control" 
             value="<?= htmlspecialchars($hostel['facilities']) ?>" required>
    </div>

    <!-- Description -->
    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($hostel['description']) ?></textarea>
    </div>

    <!-- Image -->
    <div class="mb-3">
      <label class="form-label">Current Image</label><br>
      <?php if (!empty($hostel['image'])): ?>
        <img src="../assets/css/images/<?= htmlspecialchars($hostel['image']) ?>" alt="Hostel Image" width="200" class="rounded shadow mb-2">
      <?php else: ?>
        <p class="text-muted">No image uploaded.</p>
      <?php endif; ?>
      <input type="file" name="image" class="form-control mt-2" accept="image/*">
    </div>

    <!-- Buttons -->
    <div class="d-flex justify-content-between">
      <button type="submit" class="btn btn-primary">Update Hostel</button>
      <a href="hostels.php" class="btn btn-secondary">Back</a>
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
