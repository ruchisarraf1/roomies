<?php 
session_start();
include("includes/db_connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // 1. Check passwords match
    if ($password !== $confirm_password) {
        header("Location: signup.php?msg=Passwords do not match!");
        exit;
    }

    // 2. Check if email or username already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email=? OR username=? LIMIT 1");
    $check->bind_param("ss", $email, $username);
    $check->execute();
    $check_result = $check->get_result();

    if ($check_result->num_rows > 0) {
        header("Location: signup.php?msg=Username or Email already exists!");
        exit;
    }
    $check->close();

    // 3. Hash password securely
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 4. Insert into database
    $stmt = $conn->prepare("INSERT INTO users (username, email, phone, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $phone, $hashed_password);

    if ($stmt->execute()) {
        // ✅ Auto login after registration
        $new_user_id = $stmt->insert_id;
        $_SESSION["user_id"]  = $new_user_id;
        $_SESSION["username"] = $username;
        $_SESSION["email"]    = $email;

        // ✅ Redirect to home page instead of login
        header("Location: index.php?msg=Welcome, $username!&type=success");
        exit;
    } else {
        // Error → Back to signup
        header("Location: signup.php?msg=Error: " . urlencode($stmt->error));
        exit;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: signup.php?msg=Invalid request!");
    exit;
}
?>
