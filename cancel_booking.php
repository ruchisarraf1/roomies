<?php
session_start();
include("includes/db_connect.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$booking_id = $_GET["id"] ?? null;

// If booking ID is missing
if (!$booking_id) {
    header("Location: bookings.php?msg=Invalid+booking+ID&type=error");
    exit();
}

//  Update booking status to cancelled
$sql = "UPDATE bookings SET status = 'cancelled' WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $booking_id, $user_id);

if ($stmt->execute()) {
    $notif_sql = "INSERT INTO notifications (user_id, user_type, message) VALUES (?, 'user', ?)";
    $notif_stmt = $conn->prepare($notif_sql);
    $msg = "Your booking #$booking_id has been cancelled.";
    $notif_stmt->bind_param("is", $user_id, $msg);
    $notif_stmt->execute();

    header("Location: bookings.php?msg=Booking+cancelled+successfully&type=success");
    exit();
} else {
    header("Location: bookings.php?msg=Failed+to+cancel+booking&type=error");
    exit();
}
?>
