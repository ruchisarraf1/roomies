<?php
session_start();
include 'includes/db_connect.php';

// ===== Get and validate hostel ID =====
$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<h2 class='text-center text-danger mt-5'>Invalid request!</h2>";
    exit;
}

// ===== Fetch hostel details securely =====
$stmt = $conn->prepare("SELECT * FROM hostels WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<h2 class='text-center text-danger mt-5'>Hostel not found!</h2>";
    exit;
}

$hostel = $result->fetch_assoc();

// ===== SESSION REDIRECT IF USER CLICKS BOOK NOW AND NOT LOGGED IN =====
if (isset($_GET['book']) && !isset($_SESSION['user_id'])) {
    $_SESSION['redirect_to'] = "booking.php?type=hostel&id=" . $hostel['id'];
    header("Location: login.php");
    exit();
}

// ===== Image path =====
$imagePath = "assets/css/images/" . $hostel['image'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($hostel['name']); ?> - Hostel Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .hostel-card { background: #fff; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); padding: 25px; }
        .btn-success { transition: all 0.2s ease; }
        .btn-success:hover { background-color: #218838; transform: scale(1.05); }
        img { border-radius: 12px; max-height: 400px; object-fit: cover; }
    </style>
</head>
<body>
<div class="container py-5">
    <a href="hostels.php" class="btn btn-outline-secondary mb-4">&larr; Back to Hostels</a>

    <div class="hostel-card">
        <div class="row g-4 align-items-center">
            <!-- Hostel Image -->
            <div class="col-md-6 text-center">
                <?php if (!empty($hostel['image']) && file_exists($imagePath)) : ?>
                    <img src="<?= htmlspecialchars($imagePath); ?>" class="img-fluid shadow" alt="<?= htmlspecialchars($hostel['name']); ?>">
                <?php else: ?>
                    <img src="assets/css/images/no-image.png" class="img-fluid shadow" alt="No image available">
                <?php endif; ?>
            </div>

            <!-- Hostel Details -->
            <div class="col-md-6">
                <h2 class="fw-bold mb-3"><?= htmlspecialchars($hostel['name']); ?></h2>
                <p><strong>Location:</strong> <?= htmlspecialchars($hostel['location']); ?></p>
                <p><strong>Price:</strong> Rs<?= number_format($hostel['price']); ?>/month</p>
                <p><strong>Facilities:</strong> <?= htmlspecialchars($hostel['facilities']); ?></p>
                <p><strong>Description:</strong> <?= htmlspecialchars($hostel['description']); ?></p>

                <hr>

                <!-- Book Now Section -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="booking.php?type=hostel&id=<?= $hostel['id']; ?>" class="btn btn-success w-100 mt-2">Book Now</a>
                <?php else: ?>
                    <a href="hostel_details.php?id=<?= $hostel['id']; ?>&book=1" class="btn btn-success w-100 mt-2">Book Now</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
