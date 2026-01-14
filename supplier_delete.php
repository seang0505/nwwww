<?php
// supplier_delete.php
session_start();
include('includes/db_connect.php');

// Security Check: Only Admin can delete
if ($_SESSION['role'] !== 'admin' || !isset($_GET['id'])) {
    header("Location: suppliers.php");
    exit;
}

$id = (int)$_GET['id'];

if ($id > 0) {
    // 1. Check if Supplier provides any products?
    $check_sql = "SELECT COUNT(*) FROM products WHERE supplier_id = $id AND is_deleted = 0";
    $result = $conn->query($check_sql);
    $product_count = $result->fetch_row()[0];

    if ($product_count > 0) {
        $_SESSION['error'] = "Cannot delete this supplier. They provide $product_count active products in your inventory.";
    } else {
        // 2. Safe to delete
        $sql = "DELETE FROM suppliers WHERE id = $id";
        if ($conn->query($sql) === TRUE) {
            $_SESSION['message'] = "Supplier deleted successfully.";
        } else {
            $_SESSION['error'] = "Error deleting supplier: " . $conn->error;
        }
    }
}

$conn->close();
header("Location: suppliers.php");
exit;
?>