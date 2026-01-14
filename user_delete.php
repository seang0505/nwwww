<?php
session_start();
include('includes/db_connect.php');

if ($_SESSION['role'] !== 'admin' || !isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$user_id = (int)$_GET['id'];

// Prevent admin from deleting their own session
if ($user_id == $_SESSION['user_id']) {
    $_SESSION['error'] = "You cannot delete your own active account.";
    header("Location: users.php");
    exit;
}

if ($user_id > 0) {
    $sql = "DELETE FROM users WHERE id = $user_id";
    
    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "User ID $user_id deleted successfully.";
    } else {
        $_SESSION['error'] = "Error deleting user: " . $conn->error;
    }
}

$conn->close();
header("Location: users.php");
exit;
?>