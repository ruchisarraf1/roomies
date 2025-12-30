<?php 
session_start();
session_unset();
session_destroy();

// Redirect with a success message
header("Location: ../admin_login.php?msg=Logged out successfully&type=success");
exit;
?>
