<?php
session_start();
include('includes/db_connect.php');

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || !isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$customer_id = (int)$_GET['id'];

if ($customer_id > 0) {
    // Check if the customer has existing sales (Professional Check)
    $check_sql = "SELECT COUNT(*) FROM sales WHERE customer_id = $customer_id";
    $check_result = $conn->query($check_sql);
    $sales_count = $check_result->fetch_row()[0];

    if ($sales_count > 0) {
        $_SESSION['error'] = "Cannot delete customer ID $customer_id. They have $sales_count recorded sales.";
    } else {
        // DELETE operation
        $sql = "DELETE FROM customers WHERE id = $customer_id";
        
        if ($conn->query($sql) === TRUE) {
            $_SESSION['message'] = "Customer ID $customer_id deleted successfully.";
        } else {
            $_SESSION['error'] = "Error deleting customer: " . $conn->error;
        }
    }
}

$conn->close();
header("Location: customers.php");
exit;
?>