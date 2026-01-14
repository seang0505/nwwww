<?php
// purchase_process.php
session_start();
include('includes/db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $supplier_id = $_POST['supplier_id'];
    $user_id = $_SESSION['user_id'];
    $product_ids = $_POST['product_id'];
    $quantities = $_POST['quantity'];
    $costs = $_POST['cost'];
    
    // Calculate Grand Total
    $grand_total = 0;
    for($i=0; $i<count($product_ids); $i++){
        $grand_total += ($quantities[$i] * $costs[$i]);
    }

    // 1. Insert Master Purchase Record
    $sql = "INSERT INTO purchases (supplier_id, user_id, total_amount) VALUES ('$supplier_id', '$user_id', '$grand_total')";
    if ($conn->query($sql)) {
        $purchase_id = $conn->insert_id;

        // 2. Loop through items
        for($i=0; $i<count($product_ids); $i++){
            $pid = $product_ids[$i];
            $qty = $quantities[$i];
            $cost = $costs[$i];

            if($pid != "" && $qty > 0){
                // Insert Purchase Detail
                $conn->query("INSERT INTO purchase_items (purchase_id, product_id, quantity, unit_cost) VALUES ('$purchase_id', '$pid', '$qty', '$cost')");

                // 3. UPDATE STOCK (INCREASE QUANTITY)
                // This connects the purchase to the stock table
                $conn->query("UPDATE products SET stock_qty = stock_qty + $qty, cost_price = $cost WHERE id = $pid");
            }
        }
        
        $_SESSION['message'] = "Stock purchased successfully!";
        header("Location: purchases.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>