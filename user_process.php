<?php
// user_process.php
session_start();
include('includes/db_connect.php');

// Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin' || $_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dashboard.php");
    exit;
}

$action = $_POST['action'];

// Sanitize inputs
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$username = $conn->real_escape_string($_POST['username']);
$email = $conn->real_escape_string($_POST['email']);
$phone = $conn->real_escape_string($_POST['phone']); 

if ($action == 'add') {
    $password = $_POST['password'];
    $role = 'staff'; // Default role for new users

    // Check Duplicates
    $check = $conn->query("SELECT id FROM users WHERE email='$email' OR phone='$phone' OR username='$username'");
    if ($check->num_rows > 0) {
        $_SESSION['error'] = "Username, Email, or Phone already exists!";
        header("Location: user_add.php");
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username, email, phone, password, role) 
            VALUES ('$username', '$email', '$phone', '$hashed_password', '$role')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "User created successfully!";
        header("Location: users.php");
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
        header("Location: user_add.php");
    }

} elseif ($action == 'edit' && $id > 0) {
    // --- EDIT LOGIC ---
    
    // Check Duplicates (Exclude current user)
    $check = $conn->query("SELECT id FROM users WHERE (email='$email' OR phone='$phone' OR username='$username') AND id != $id");
    if ($check->num_rows > 0) {
        $_SESSION['error'] = "Username, Email, or Phone already taken by another user!";
        header("Location: user_edit.php?id=$id");
        exit;
    }

    // Handle Password Change
    $password_sql = "";
    if (!empty($_POST['password'])) {
        $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $password_sql = ", password = '$hashed_password'";
    }

    // Update Query (Uses 'phone' and DOES NOT update 'role')
    $sql = "UPDATE users SET 
            username = '$username', 
            email = '$email', 
            phone = '$phone' 
            $password_sql 
            WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "User updated successfully!";
        header("Location: users.php");
    } else {
        $_SESSION['error'] = "Error updating user: " . $conn->error;
        header("Location: user_edit.php?id=$id");
    }
}

$conn->close();
?>