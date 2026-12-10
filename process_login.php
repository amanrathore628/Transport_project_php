<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Debug information
    error_log("Login attempt - Email: " . $username);

    // Query to check user credentials using email as username
    $sql = "SELECT user_id, name, email, password, profile_photo, role FROM users WHERE email = '$username'";
    $result = $conn->query($sql);

    // Debug information
    error_log("SQL Query: " . $sql);
    error_log("Query result rows: " . ($result ? $result->num_rows : 'query failed'));

    if ($result && $result->num_rows == 1) {
        $user = $result->fetch_assoc();
        // Debug information
        error_log("User found - ID: " . $user['user_id'] . ", Name: " . $user['name']);
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Debug information
            error_log("Password verified successfully");
            
            // Set session variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['email'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['profile_photo'] = $user['profile_photo'] ? $user['profile_photo'] : 'default.png';
            $_SESSION['role'] = $user['role'];
            $_SESSION['show_welcome_popup'] = true;

            // Debug information
            error_log("Session variables set - User ID: " . $_SESSION['user_id']);

            // Redirect to index page
            header("Location: index.php");
            exit();
        } else {
            error_log("Password verification failed");
            $_SESSION['error'] = "Invalid password";
            header("Location: login.php");
            exit();
        }
    } else {
        error_log("User not found in database");
        $_SESSION['error'] = "User not found";
        header("Location: login.php");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?> 