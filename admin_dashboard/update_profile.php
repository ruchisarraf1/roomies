<?php 
session_start();
include '../includes/db_connect.php';

//  Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

$admin_id = $_SESSION['admin_id'];
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$password = trim($_POST['password']);

//  Validate basic fields
if (empty($name) || empty($email)) {
    header("Location: profile.php?msg=Please fill in all required fields.");
    exit;
}

try {
    if ($password !== "") {
        // 🧩 Hash and update new password
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $query = "UPDATE admins SET name=?, email=?, password=? WHERE id=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssi", $name, $email, $hashed, $admin_id);
    } else {
        //  Keep existing password untouched
        $query = "UPDATE admins SET name=?, email=? WHERE id=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssi", $name, $email, $admin_id);
    }

    if ($stmt->execute()) {
        $_SESSION['admin_name'] = $name;
        header("Location: profile.php?msg=Your profile was updated successfully!");
    } else {
        header("Location: profile.php?msg=Error updating profile. Please try again.");
    }
} catch (Exception $e) {
    header("Location: profile.php?msg=Unexpected error occurred: " . urlencode($e->getMessage()));
}

exit;
?>
