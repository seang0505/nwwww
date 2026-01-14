<?php
session_start();
include('includes/db_connect.php');

// Security Check: Only Admin should delete sales history
if ($_SESSION['role'] !== 'admin' || !isset($_GET['id'])) {
    if (isset($_GET['ajax'])) {
        echo "Unauthorized access";
        exit;
    }
    header("Location: dashboard.php");
    exit;
}

$sale_id = (int)$_GET['id'];

if ($sale_id > 0) {
    // Start transaction to ensure stock and records are updated together
    $conn->begin_transaction();

    try {
        // 1. Get items in this sale to restore stock levels before deleting
        $items_query = $conn->query("SELECT product_id, quantity FROM sale_items WHERE sale_id = $sale_id");
        while ($item = $items_query->fetch_assoc()) {
            $p_id = $item['product_id'];
            $qty = $item['quantity'];
            // Add stock back to the product table
            $conn->query("UPDATE products SET stock_qty = stock_qty + $qty WHERE id = $p_id");
        }

        // 2. Delete the line items from 'sale_items'
        $conn->query("DELETE FROM sale_items WHERE sale_id = $sale_id");

        // 3. Delete the master record from 'sales'
        $conn->query("DELETE FROM sales WHERE id = $sale_id");

        // If we reached here, commit the changes
        $conn->commit();

        if (isset($_GET['ajax'])) {
            echo "success"; // This tells the AJAX script to fade out the row
            exit;
        } else {
            $_SESSION['message'] = "Sale #$sale_id deleted and stock restored successfully.";
        }

    } catch (Exception $e) {
        // If anything fails, undo everything
        $conn->rollback();
        if (isset($_GET['ajax'])) {
            echo "Error: " . $conn->error;
            exit;
        } else {
            $_SESSION['error'] = "Delete failed: " . $conn->error;
        }
    }
}

$conn->close();
header("Location: reports.php");
exit;
?>