<?php
session_start();
include("includes/db_connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email_or_username = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // Search for user
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? OR username=? LIMIT 1");
    $stmt->bind_param("ss", $email_or_username, $email_or_username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user["password"])) {
            // Save session
            $_SESSION["user_id"]  = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["email"]    = $user["email"];

            // ✅ Redirect based on Book Now or normal login
            if (isset($_SESSION['redirect_to'])) {
                $redirect_page = $_SESSION['redirect_to'];
                unset($_SESSION['redirect_to']); // clear session
                header("Location: " . $redirect_page);
                exit;
            } else {
                // Normal login → go to homepage
                header("Location: index.php?msg=Welcome back, {$user['username']}&type=success");
                exit;
            }
        } else {
            // Wrong password
            header("Location: login.php?error=Invalid password!");
            exit;
        }
    } else {
        // User not found → redirect to signup
        header("Location: signup.php?msg=User not found! Please register first.&type=warning");
        exit;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: login.php");
    exit;
}
?>
