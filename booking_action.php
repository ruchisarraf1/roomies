<?php
session_start();
include 'includes/db_connect.php';

// ===== Check if user is logged in =====
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id  = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'User';

// ===== Allow only POST requests =====
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// ===== Collect POST data =====
$name       = $_POST['name'] ?? '';
$phone      = $_POST['phone'] ?? '';
$checkin    = $_POST['checkin'] ?? '';
$checkout   = $_POST['checkout'] ?? '';
$type       = $_POST['type'] ?? '';
$item_id    = $_POST['item_id'] ?? '';
$item_name  = $_POST['item_name'] ?? '';
$item_image = $_POST['item_image'] ?? '';

if (empty($name) || empty($phone) || empty($checkin) || empty($checkout) || empty($type) || empty($item_id)) {
    die("All fields are required.");
}

// ===== Validate booking duration for hostels =====
$diff = (strtotime($checkout) - strtotime($checkin)) / (60 * 60 * 24);

if ($type === 'hostel' && $diff != 30) {
    die("Hostels must be booked for exactly 30 days.");
}

// ===== Check if the item is already booked for the period =====
$check_sql = "SELECT * FROM bookings 
              WHERE item_id = ? 
              AND type = ? 
              AND status IN ('pending','approved')
              AND (
                    (checkin <= ? AND checkout >= ?) OR
                    (checkin <= ? AND checkout >= ?) OR
                    (checkin >= ? AND checkout <= ?)
                  )";

$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param(
    "isssssss",
    $item_id, $type,
    $checkin, $checkin,
    $checkout, $checkout,
    $checkin, $checkout
);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    die("Sorry! This $type is already booked for the selected period.");
}

// ===== Insert booking into database =====
$sql = "INSERT INTO bookings 
        (user_id, name, phone, checkin, checkout, booking_date, status, type, item_id, item_name, item_image)
        VALUES (?, ?, ?, ?, ?, NOW(), 'pending', ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// Correct bind_param: i=int, s=string
$stmt->bind_param("isssssiss", $user_id, $name, $phone, $checkin, $checkout, $type, $item_id, $item_name, $item_image);

if ($stmt->execute()) {

    // ===== Add notification for the user =====
    $msg_user = "You booked a $type: $item_name from $checkin to $checkout.";
    $notif = $conn->prepare("INSERT INTO notifications (user_id, message, type, user_type, created_at)
                             VALUES (?, ?, 'info', 'user', NOW())");
    $notif->bind_param("is", $user_id, $msg_user);
    $notif->execute();

    // ===== Redirect to bookings page with success message =====
    header("Location: bookings.php?msg=Booking successful&type=success");
    exit;

} else {
    die("Error: " . $stmt->error);
}
?>
