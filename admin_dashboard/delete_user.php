<?php 
session_start();
include '../includes/db_connect.php';

//  Verify admin session
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

//  Validate user ID
$id = $_GET['id'] ?? '';
if (empty($id) || !is_numeric($id)) {
    header("Location: users.php?msg=Invalid+User+ID&type=error");
    exit;
}

//  Check if user exists
$check = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
if (mysqli_num_rows($check) === 0) {
    header("Location: users.php?msg=User+not+found&type=error");
    exit;
}
$user = mysqli_fetch_assoc($check);

//  Delete related bookings first
mysqli_query($conn, "DELETE FROM room_bookings WHERE user_id='$id'");
mysqli_query($conn, "DELETE FROM hostel_bookings WHERE user_id='$id'");

//  Delete profile image if exists
$profile_dir = "../uploads/";
if (!empty($user['image']) && file_exists($profile_dir . $user['image'])) {
    unlink($profile_dir . $user['image']);
}

//  Finally delete user
if (mysqli_query($conn, "DELETE FROM users WHERE id='$id'")) {
    header("Location: users.php?msg=deleted&type=success");
    exit;
} else {
    header("Location: users.php?msg=error&type=error");
    exit;
}
?>
