<?php
// ajax_get_products.php
include('includes/db_connect.php');

if (isset($_GET['supplier_id'])) {
    $supplier_id = (int)$_GET['supplier_id'];
    
    // ទាញយកផលិតផលដែលផ្គត់ផ្គង់ដោយ Supplier នេះ និងមិនទាន់លុប (is_deleted = 0)
    $sql = "SELECT id, name, stock_qty, cost_price 
            FROM products 
            WHERE supplier_id = $supplier_id AND is_deleted = 0 
            ORDER BY name ASC";
            
    $result = $conn->query($sql);
    
    $products = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    // ផ្ញើទិន្នន័យត្រឡប់ទៅវិញជា JSON
    echo json_encode($products);
}
?>