<?php
session_start();
include 'includes/db_connect.php';

$user_id  = $_SESSION['user_id'] ?? null;
$username = $_SESSION['username'] ?? 'User';

if (!$user_id) {
    $_SESSION['redirect_to'] = $_SERVER['REQUEST_URI'];
    header("Location: login.php");
    exit;
}

// ===== Detect type and item ID =====
$type = $_GET['type'] ?? '';
$id   = $_GET['id'] ?? $_GET['room_id'] ?? $_GET['hostel_id'] ?? '';

if (empty($type)) {
    if (isset($_GET['room_id'])) $type = 'room';
    elseif (isset($_GET['hostel_id'])) $type = 'hostel';
}

if (empty($type) || empty($id)) {
    die("<h2 style='text-align:center;color:red;margin-top:40px;'>Invalid booking request!</h2>");
}

// ===== Fetch item details =====
if ($type === 'room') $query = "SELECT * FROM rooms WHERE id = ?";
elseif ($type === 'hostel') $query = "SELECT * FROM hostels WHERE id = ?";
else die("<h2 style='text-align:center;color:red;margin-top:40px;'>Invalid type!</h2>");

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("<h2 style='text-align:center;color:red;margin-top:40px;'>Item not found!</h2>");
}

$item = $result->fetch_assoc();
$imagePath = "assets/css/images/" . $item['image'];

// ===== Booking processing =====
$booking_error   = '';
$booking_success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = $_POST['name'] ?? '';
    $phone    = $_POST['phone'] ?? '';
    $checkin  = $_POST['checkin'] ?? '';
    $checkout = $_POST['checkout'] ?? '';

    if (!$name || !$phone || !$checkin || !$checkout) {
        $booking_error = "All fields are required.";
    } else {
        $diff = (strtotime($checkout) - strtotime($checkin)) / (60 * 60 * 24);

        if ($diff <= 0) {
            $booking_error = "Check-out date must be after check-in date.";
        } else {
            // Check overlapping bookings
            $check_sql = "SELECT * FROM bookings 
                          WHERE item_id = ? AND type = ? AND status IN ('pending','approved')
                          AND NOT (checkout <= ? OR checkin >= ?)";
            $check_stmt = $conn->prepare($check_sql);
            $check_stmt->bind_param("isss", $id, $type, $checkin, $checkout);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();

            if ($check_result->num_rows > 0) {
                $booking_error = "Sorry! This $type is already booked for the selected period.";
            } else {
                // Insert booking
                $insert_sql = "INSERT INTO bookings 
                               (user_id, name, phone, checkin, checkout, booking_date, status, type, item_id, item_name, item_image)
                               VALUES (?, ?, ?, ?, ?, NOW(), 'pending', ?, ?, ?, ?)";
                $insert_stmt = $conn->prepare($insert_sql);

                // Correct bind_param: 9 variables
                $insert_stmt->bind_param(
                    "isssssiss",
                    $user_id,
                    $name,
                    $phone,
                    $checkin,
                    $checkout,
                    $type,
                    $id,
                    $item['name'],
                    $item['image']
                );

                if ($insert_stmt->execute()) {
                    $booking_success = "Booking successful for {$item['name']} from $checkin to $checkout!";
                } else {
                    $booking_error = "Database error: " . $insert_stmt->error;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking - <?= htmlspecialchars($item['name']); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-img-top { max-height: 300px; object-fit: cover; border-radius: 12px; }
        .top-buttons { margin-bottom: 20px; }
        .top-buttons .btn { margin-right: 10px; }
        .alert-message { margin-bottom: 20px; }
    </style>
</head>
<body class="bg-light">

<div class="container mt-4">

    <!-- Dashboard & Back buttons -->
    <div class="top-buttons">
        <a href="dashboard.php" class="btn btn-secondary">← Dashboard</a>
        <a href="<?= $type === 'room' ? 'rooms.php' : 'hostels.php'; ?>" class="btn btn-secondary">← Back to <?= ucfirst($type === 'room' ? 'Rooms' : 'Hostels'); ?></a>
    </div>

    <h2 class="mb-4">Confirm Your Booking</h2>

    <div class="row">
        <!-- Left: Item Details -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-3">
                <?php if (!empty($item['image']) && file_exists($imagePath)): ?>
                    <img src="<?= htmlspecialchars($imagePath); ?>" class="card-img-top" alt="<?= htmlspecialchars($item['name']); ?>">
                <?php else: ?>
                    <img src="assets/images/no-image.png" class="card-img-top" alt="No image">
                <?php endif; ?>
                <div class="card-body">
                    <h4><?= htmlspecialchars($item['name']); ?></h4>
                    <p><strong>Location:</strong> <?= htmlspecialchars($item['location']); ?></p>
                    <p><strong>Price:</strong> Rs<?= number_format($item['price']); ?>/month</p>
                    <p><strong>Facilities:</strong> <?= htmlspecialchars($item['facilities']); ?></p>
                    <p><strong>Description:</strong> <?= htmlspecialchars($item['description']); ?></p>
                </div>
            </div>
        </div>

        <!-- Right: Booking Form -->
        <div class="col-md-6">
            <div class="card shadow-sm p-4">

                <!-- Message Box -->
                <?php if($booking_error): ?>
                    <div class="alert alert-danger alert-message"><?= htmlspecialchars($booking_error) ?></div>
                <?php endif; ?>
                <?php if($booking_success): ?>
                    <div class="alert alert-success alert-message"><?= htmlspecialchars($booking_success) ?></div>
                <?php endif; ?>

                <h4 class="mb-3">Booking Form</h4>
                <form method="POST" action="">
                    <input type="hidden" name="type" value="<?= htmlspecialchars($type); ?>">
                    <input type="hidden" name="item_id" value="<?= htmlspecialchars($item['id']); ?>">
                    <input type="hidden" name="item_name" value="<?= htmlspecialchars($item['name']); ?>">
                    <input type="hidden" name="item_image" value="<?= htmlspecialchars($item['image']); ?>">

                    <div class="mb-3">
                        <label class="form-label">Your Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($username); ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Check-in Date</label>
                        <input type="date" name="checkin" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Check-out Date</label>
                        <input type="date" name="checkout" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Confirm Booking</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
