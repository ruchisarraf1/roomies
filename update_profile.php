<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id  = $_SESSION['user_id'];
$username = $_POST['username'] ?? '';
$email    = $_POST['email'] ?? '';
$phone    = $_POST['phone'] ?? '';

if (empty($username) || empty($email)) {
    header("Location: profile.php?msg=All fields are required!");
    exit;
}

// Update user info
$stmt = $conn->prepare("UPDATE users SET username=?, email=?, phone=? WHERE id=?");
$stmt->bind_param("sssi", $username, $email, $phone, $user_id);

if ($stmt->execute()) {
    $_SESSION['username'] = $username; // dashboard greeting update
    header("Location: profile.php?msg=Profile updated successfully!");
    exit;
} else {
    header("Location: profile.php?msg=Error updating profile");
    exit;
}

$stmt->close();
$conn->close();
?>
