<?php
include '../includes/db_connect.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

$id = $_GET['id'] ?? '';
if ($id) {
    mysqli_query($conn, "DELETE FROM rooms WHERE id=$id");
}
header("Location: rooms.php?msg=deleted");
exit;
?>
