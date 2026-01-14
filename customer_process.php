<?php
// customer_process.php
session_start();
include('includes/db_connect.php');

// Security Check
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dashboard.php");
    exit;
}

$action = $_POST['action'];

// Sanitize inputs
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name = $conn->real_escape_string($_POST['name']);
$phone = $conn->real_escape_string($_POST['phone']);

if ($action == 'add') {
    // 1. CHECK DUPLICATE PHONE BEFORE INSERTING
    $check_phone = $conn->query("SELECT id FROM customers WHERE phone = '$phone'");
    
    if ($check_phone->num_rows > 0) {
        // បើមានលេខនេះហើយ -> បង្ហាញ Error ហើយឱ្យត្រឡប់ទៅទំព័រ Add វិញ
        $_SESSION['error'] = "The phone number '$phone' is already registered to another customer.";
        header("Location: customer_add.php"); 
        exit;
    }

    // 2. INSERT NEW CUSTOMER
    $sql = "INSERT INTO customers (name, phone) VALUES ('$name', '$phone')";
    
    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "Customer '$name' added successfully!";
        header("Location: customers.php"); // ជោគជ័យ -> ទៅតារាងវិញ
    } else {
        $_SESSION['error'] = "Error adding customer: " . $conn->error;
        header("Location: customer_add.php");
    }

} elseif ($action == 'edit' && $id > 0) {
    // CHECK DUPLICATE PHONE (Excluding current customer)
    $check_phone = $conn->query("SELECT id FROM customers WHERE phone = '$phone' AND id != $id");
    
    if ($check_phone->num_rows > 0) {
        $_SESSION['error'] = "The phone number '$phone' is already taken.";
        header("Location: customer_edit.php?id=$id");
        exit;
    }

    $sql = "UPDATE customers SET name = '$name', phone = '$phone' WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "Customer updated successfully!";
        header("Location: customers.php");
    } else {
        $_SESSION['error'] = "Error updating customer: " . $conn->error;
        header("Location: customer_edit.php?id=$id");
    }

} else {
    $_SESSION['error'] = "Invalid action.";
    header("Location: customers.php");
}

$conn->close();
exit;
?>