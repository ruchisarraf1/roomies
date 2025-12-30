<?php
session_start();
include '../includes/db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit;
}

$id = $_GET['id'] ?? '';
if ($id) {
    mysqli_query($conn, "DELETE FROM hostels WHERE id=$id");
}

header("Location: hostels.php?msg=deleted");
exit;
?>
