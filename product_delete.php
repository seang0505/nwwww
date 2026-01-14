<?php
// product_delete.php
session_start();
include('includes/db_connect.php');

// --- KAE TRENG NIS ---
if (!isset($_SESSION['logged_in'])) {
    header("Location: index.php");
    exit;
}
// ... កូដនៅសល់ទុកដដែល

$id = (int)$_GET['id'];

// 1. CHECK FIRST: Has this product ever been sold?
// We check the 'sale_items' table to see if this product ID exists there.
$check_sql = "SELECT COUNT(*) as total_sales FROM sale_items WHERE product_id = $id";
$check_result = $conn->query($check_sql);
$data = $check_result->fetch_assoc();
$sales_count = $data['total_sales'];

if ($sales_count > 0) {
    // SCENARIO A: It has been sold before.
    // We STOP here and give a friendly error message, just like your Customer page.
    
    // Optional: Get the product name for a better message
    $name_check = $conn->query("SELECT name FROM products WHERE id = $id");
    $prod_name = ($name_check->num_rows > 0) ? $name_check->fetch_assoc()['name'] : "ID $id";

    $_SESSION['error'] = "Cannot delete product '$prod_name'. It has $sales_count recorded sales.";
    
} else {
    // SCENARIO B: It has NEVER been sold.
    // It is safe to permanently delete it.
    
    // First, delete the image file if it exists to save space (Optional but good practice)
    $img_sql = "SELECT image_path FROM products WHERE id = $id";
    $img_res = $conn->query($img_sql);
    if ($img_res->num_rows > 0) {
        $img_path = $img_res->fetch_assoc()['image_path'];
        if (!empty($img_path) && file_exists($img_path)) {
            unlink($img_path); // Delete the file from the folder
        }
    }

    // Now delete from database
    $sql = "DELETE FROM products WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "Product permanently deleted.";
    } else {
        $_SESSION['error'] = "Error deleting product: " . $conn->error;
    }
}

$conn->close();
header("Location: products.php");
exit;
?>