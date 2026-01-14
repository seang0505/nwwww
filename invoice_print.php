<?php
// invoice_print.php
session_start();
include('includes/db_connect.php');

// 1. Check ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Invoice ID");
}

$sale_id = intval($_GET['id']);

// 2. Fetch Sale Info
$sale_sql = "SELECT s.*, c.name AS customer_name, c.phone AS customer_phone, u.username AS seller_name 
             FROM sales s
             LEFT JOIN customers c ON s.customer_id = c.id
             LEFT JOIN users u ON s.user_id = u.id
             WHERE s.id = $sale_id";
$sale_res = $conn->query($sale_sql);

if (!$sale_res || $sale_res->num_rows == 0) {
    die("Invoice not found.");
}

$sale = $sale_res->fetch_assoc();

// 3. Fetch Items (Join with products to get current price as fallback)
$items_sql = "SELECT si.*, p.name AS product_name, p.category, p.selling_price AS current_product_price
              FROM sale_items si 
              JOIN products p ON si.product_id = p.id 
              WHERE si.sale_id = $sale_id";
$items_res = $conn->query($items_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?php echo sprintf('%04d', $sale_id); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #333;
            margin: 40px;
        }
        .header {
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 20px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 10px;
        }
        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .info-column {
            width: 45%;
        }
        .info-label {
            font-weight: bold;
            display: inline-block;
            width: 100px;
        }
        .products-title {
            font-weight: bold;
            color: #4e73df;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f8f9fc;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .grand-total-row td {
            border: none;
        }
        .grand-total-label {
            font-weight: bold;
            text-align: right;
            padding-right: 15px;
            white-space: nowrap; /* កុំឱ្យអក្សរដាច់ */
        }
        .grand-total-amount {
            font-weight: bold;
            color: #4e73df;
            border: 1px solid #ddd;
            min-width: 100px; /* ធានាថាប្រអប់លេខធំល្មម */
        }
        
        /* Print Settings */
        @media print {
            @page { margin: 0.5cm; }
            body { margin: 0; padding: 20px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        Transaction Details
    </div>

    <div class="info-section">
        <div class="info-column">
            <div><span class="info-label">Invoice Date:</span> <?php echo date('Y-m-d H:i:s', strtotime($sale['sale_date'])); ?></div>
            <div><span class="info-label">Processed By:</span> <?php echo htmlspecialchars($sale['seller_name']); ?></div>
        </div>
        <div class="info-column">
            <div><span class="info-label">Customer:</span> <?php echo $sale['customer_name'] ? htmlspecialchars($sale['customer_name']) : 'General Customer'; ?></div>
            <div><span class="info-label">Phone:</span> <?php echo $sale['customer_phone'] ? htmlspecialchars($sale['customer_phone']) : 'N/A'; ?></div>
        </div>
    </div>

    <div class="products-title">Products Sold</div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price/Unit</th>
                <th style="width: 10%;">Qty</th>
                <th style="width: 15%;">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $i = 1;
            if ($items_res && $items_res->num_rows > 0) {
                while($item = $items_res->fetch_assoc()): 
                    // Calculate totals safely
                    $qty = $item['quantity'];
                    
                    if (isset($item['subtotal'])) {
                        $line_total = $item['subtotal'];
                        $unit_price = ($qty > 0) ? ($line_total / $qty) : 0;
                    } elseif (isset($item['price'])) {
                        $unit_price = $item['price'];
                        $line_total = $unit_price * $qty;
                    } else {
                        $unit_price = $item['current_product_price'];
                        $line_total = $unit_price * $qty;
                    }
            ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                <td><?php echo htmlspecialchars($item['category']); ?></td>
                <td>$<?php echo number_format($unit_price, 2); ?></td>
                <td><?php echo $qty; ?></td>
                <td>$<?php echo number_format($line_total, 2); ?></td>
            </tr>
            <?php 
                endwhile; 
            } else {
                echo "<tr><td colspan='6' style='text-align:center;'>No items found.</td></tr>";
            }
            ?>
        </tbody>
        <tfoot>
            <?php if ($sale['discount_total'] > 0): ?>
            <tr class="grand-total-row">
                <td colspan="4"></td>
                <td class="grand-total-label" style="color: #e74a3b;">Discount:</td>
                <td class="grand-total-amount" style="color: #e74a3b;">-$<?php echo number_format($sale['discount_total'], 2); ?></td>
            </tr>
            <?php endif; ?>

            <tr class="grand-total-row">
                <td colspan="4"></td>
                <td class="grand-total-label">GRAND TOTAL (PAID) :</td>
                <td class="grand-total-amount">$<?php echo number_format($sale['total_amount'], 2); ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #4e73df; color: white; border: none; border-radius: 5px;">Print Invoice</button>
        <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer; background: #858796; color: white; border: none; border-radius: 5px; margin-left: 10px;">Close</button>
    </div>

</body>
</html>