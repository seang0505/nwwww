<?php
session_start();
include('includes/db_connect.php'); // Include the database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get and sanitize user input
    $username = $conn->real_escape_string($_POST['username']);
    $password = $conn->real_escape_string($_POST['password']);
    
    // SQL query to find the user using plain-text comparison
    // This matches the "No Hash" logic implemented in user_edit.php and user_process.php
    $sql = "SELECT id, username, password, role FROM users WHERE username = '$username' AND password = '$password'";
    
    $result = $conn->query($sql);

    if ($result && $result->num_rows == 1) {
        // Login Successful
        $user = $result->fetch_assoc();
        
        // Set Session variables for the system
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = strtolower($user['role']); // Ensure 'admin' or 'staff' is lowercase
        $_SESSION['logged_in'] = true;

        // Redirect to the Dashboard
        header("Location: dashboard.php");
        exit;
    } else {
        // Login Failed
        $_SESSION['error_message'] = "Invalid Username or Password.";
        header("Location: index.php");
        exit;
    }
}

$conn->close();
?>