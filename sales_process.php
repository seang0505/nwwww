<?php
session_start();
include('includes/db_connect.php');

// Security Check
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dashboard.php");
    exit;
}

$customer_id = (int)$_POST['customer_id'];
$user_id = (int)$_POST['user_id'];
$product_ids = $_POST['product_id'];
$quantities = $_POST['quantity'];
$discounts = $_POST['discount']; 

if ($customer_id == 0) {
    $_SESSION['error'] = "Please select a valid customer.";
    header("Location: sales.php");
    exit;
}

// 1. START THE TRANSACTION
$conn->begin_transaction();
$grand_total = 0;
$total_discount_amount = 0; 
$items_to_process = [];

try {
    // --- Phase A: Pre-Check and Prepare Data ---
    foreach ($product_ids as $key => $pid) {
        $qty = (int)$quantities[$key];
        $disc = (float)$discounts[$key]; 

        if ($pid != "" && $qty > 0) {
            $product_id = (int)$pid;

            // FIX: Select 'selling_price' instead of 'price'
            $product_sql = "SELECT selling_price, stock_qty FROM products WHERE id = $product_id FOR UPDATE";
            $product_result = $conn->query($product_sql);
            
            if ($product_result->num_rows == 0) {
                throw new Exception("Product ID $product_id not found.");
            }
            $product = $product_result->fetch_assoc();
            
            // Stock Check
            if ($product['stock_qty'] < $qty) {
                throw new Exception("Insufficient stock for product ID $product_id.");
            }
            
            // FIX: Use 'selling_price' for calculations
            // Calculation: (Selling Price * Qty) - Discount
            $unit_price = $product['selling_price'];
            $subtotal = ($unit_price * $qty) - $disc;
            
            $grand_total += $subtotal;
            $total_discount_amount += $disc; 
            
            $items_to_process[] = [
                'product_id' => $product_id,
                'quantity' => $qty,
                'unit_price' => $unit_price, // Store correct price
                'discount' => $disc
            ];
        }
    }
    
    if (empty($items_to_process)) {
        throw new Exception("No valid products selected for the sale.");
    }
    
    // --- Phase B: Record the Master Sale ---
    $sale_sql = "INSERT INTO sales (customer_id, user_id, total_amount, discount_total) 
                 VALUES ($customer_id, $user_id, $grand_total, $total_discount_amount)";
    
    if (!$conn->query($sale_sql)) {
        throw new Exception("Failed to record master sale.");
    }
    $sale_id = $conn->insert_id;

    // --- Phase C: Record Sale Items & Deduct Stock ---
    foreach ($items_to_process as $item) {
        $pid = $item['product_id'];
        $qty = $item['quantity'];
        $price = $item['unit_price'];

        // Insert into sale_items
        $item_sql = "INSERT INTO sale_items (sale_id, product_id, quantity, unit_price) 
                     VALUES ($sale_id, $pid, $qty, $price)";
        if (!$conn->query($item_sql)) {
            throw new Exception("Failed to record sale item.");
        }
        
        // Auto Stock Deduction
        $stock_deduct_sql = "UPDATE products SET stock_qty = stock_qty - $qty WHERE id = $pid";
        if (!$conn->query($stock_deduct_sql)) {
            throw new Exception("Failed to deduct stock.");
        }
    }

    // Success
    $conn->commit();
    $_SESSION['message'] = "Invoice #$sale_id created! Total Paid: $" . number_format($grand_total, 2);
    
    // Redirect to Invoice View
    header("Location: invoice_view.php?id=" . $sale_id);
    exit;

} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['error'] = "Sale Failed: " . $e->getMessage();
    header("Location: sales.php");
    exit;
}

$conn->close();
?>