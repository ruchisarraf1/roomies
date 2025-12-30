<?php
$host = "localhost";
$user = "root";      // default user in XAMPP
$pass = "";          // default has no password
$dbname = "roomies"; 

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
