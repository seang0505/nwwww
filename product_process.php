<?php
// product_process.php
session_start();
include('includes/db_connect.php');

// --- KAE TRENG NIS ---
if (!isset($_SESSION['logged_in'])) { // ឈប់ឆែក Admin ត្រង់នេះ
    header("Location: index.php");
    exit;
}

// ... កូដខាងក្រោមទុកដដែល
$action = $_POST['action'];

// Sanitize variables
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

// +++ 1. CAPTURE SUPPLIER ID (NEW) +++
// ប្រសិនបើមានការជ្រើសរើស Supplier យកលេខ ID, បើអត់ទេ ដាក់ថា NULL
$supplier_id = isset($_POST['supplier_id']) && !empty($_POST['supplier_id']) ? (int)$_POST['supplier_id'] : 'NULL';

$category = $conn->real_escape_string($_POST['category']);
$name = $conn->real_escape_string($_POST['name']);
$cost_price = (float)$_POST['cost_price']; 
$selling_price = (float)$_POST['selling_price']; 
$stock_qty = (int)$_POST['stock_qty'];

// --- IMAGE UPLOAD HANDLING ---
$image_path_sql = "";
$final_image_value = "NULL"; 
$upload_ok = true;

if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
    $target_dir = "uploads/";
    $file_extension = pathinfo($_FILES["product_image"]["name"], PATHINFO_EXTENSION);
    $new_file_name = uniqid() . "." . strtolower($file_extension);
    $target_file = $target_dir . $new_file_name;

    $check = getimagesize($_FILES["product_image"]["tmp_name"]);
    if($check !== false) {
        if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
            $image_path_sql = ", image_path = '$target_file'";
            $final_image_value = "'$target_file'";
        } else {
            $_SESSION['error'] = "Failed to move uploaded file.";
            $upload_ok = false;
        }
    } else {
        $_SESSION['error'] = "File is not a valid image.";
        $upload_ok = false;
    }
}

// --- LOGIC START ---

if ($action == 'add' && $upload_ok) {
    // CHECK 1: Is there an ACTIVE product with this name?
    $check_active = $conn->query("SELECT id FROM products WHERE name = '$name' AND is_deleted = 0");
    
    if ($check_active->num_rows > 0) {
        $_SESSION['error'] = "The product '$name' is already in stock.";
        header("Location: product_add.php");
        exit;
    }

    // CHECK 2: Is there a DELETED product with this name?
    $check_deleted = $conn->query("SELECT id FROM products WHERE name = '$name' AND is_deleted = 1");

    if ($check_deleted->num_rows > 0) {
        // Deleted duplicate found -> REACTIVATE IT
        $deleted_row = $check_deleted->fetch_assoc();
        $old_id = $deleted_row['id'];

        // +++ UPDATE SUPPLIER ID HERE TOO +++
        $sql = "UPDATE products SET 
                is_deleted = 0,
                supplier_id = $supplier_id,
                category = '$category',
                cost_price = $cost_price, 
                selling_price = $selling_price, 
                stock_qty = $stock_qty 
                $image_path_sql 
                WHERE id = $old_id";
        
        if ($conn->query($sql) === TRUE) {
            $_SESSION['message'] = "Product '$name' was previously deleted. It has been restored and updated!";
        } else {
            $_SESSION['error'] = "Error restoring product: " . $conn->error;
        }

    } else {
        // No duplicates found -> INSERT NEW
        // +++ INSERT SUPPLIER ID +++
        $sql = "INSERT INTO products (supplier_id, category, name, cost_price, selling_price, stock_qty, image_path) 
                VALUES ($supplier_id, '$category', '$name', $cost_price, $selling_price, $stock_qty, $final_image_value)";
        
        if ($conn->query($sql) === TRUE) {
            $_SESSION['message'] = "Product '$name' added successfully!";
        } else {
            $_SESSION['error'] = "Error adding product: " . $conn->error;
        }
    }

} elseif ($action == 'edit' && $id > 0 && $upload_ok) {
    // Edit Logic
    $check_sql = "SELECT id FROM products WHERE name = '$name' AND id != $id";
    if ($conn->query($check_sql)->num_rows > 0) {
        $_SESSION['error'] = "Name '$name' is taken by another product.";
        header("Location: product_edit.php?id=$id"); 
        exit;
    }

    // +++ UPDATE SUPPLIER ID (If you plan to add supplier field to edit page later) +++
    // Note: If you haven't added the supplier dropdown to product_edit.php yet, 
    // $supplier_id will be NULL or 0, so be careful. 
    // For now, I will include it, assuming you might add it to edit page later.
    // If you don't want to update supplier on edit, remove "supplier_id = $supplier_id," below.
    
    $update_supplier_sql = "";
    if($supplier_id !== 'NULL' && $supplier_id > 0) {
        $update_supplier_sql = "supplier_id = $supplier_id,";
    }

    $sql = "UPDATE products SET 
            $update_supplier_sql
            category = '$category', 
            name = '$name', 
            cost_price = $cost_price, 
            selling_price = $selling_price,
            stock_qty = $stock_qty 
            $image_path_sql 
            WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "Product updated successfully!";
    } else {
        $_SESSION['error'] = "Error updating product: " . $conn->error;
    }
}

$conn->close();
header("Location: products.php");
exit;
?>