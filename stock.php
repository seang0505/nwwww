<?php
// stock.php
session_start();
include('includes/db_connect.php');

// Security Check
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

include('includes/header.php');
?>

<div class="container-fluid">
    
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Stock Inventory</h1>
        <a href="purchase_add.php" class="btn btn-success shadow-sm">
            <i class="fas fa-cart-plus fa-sm text-white-50"></i> Buy New Stock
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-success text-white">
            <h6 class="m-0 font-weight-bold">Current Stock</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover" id="stockTable" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th>ID</th>             <th>Product Name</th>   <th>Category</th>       <th>Supplier</th>       <th>Cost Price</th>     <th>Selling Price</th>  <th class="text-center">Stock Qty</th> </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stock_sql = "SELECT p.*, s.name AS supplier_name 
                                      FROM products p 
                                      LEFT JOIN suppliers s ON p.supplier_id = s.id 
                                      WHERE p.is_deleted = 0 
                                      ORDER BY p.stock_qty ASC";
                        $stock_result = $conn->query($stock_sql);

                        if ($stock_result->num_rows > 0) {
                            while($prod = $stock_result->fetch_assoc()) {
                                $stock_class = ($prod['stock_qty'] == 0) ? 'text-danger font-weight-bold' : 'text-dark font-weight-bold';
                                $bg_class = ($prod['stock_qty'] < 10) ? 'table-warning' : ''; 
                                $supplier_display = !empty($prod['supplier_name']) ? $prod['supplier_name'] : '<span class="text-muted">N/A</span>';

                                echo "<tr class='$bg_class'>";
                                echo "<td>" . sprintf('%04d', $prod['id']) . "</td>";
                                echo "<td>" . htmlspecialchars($prod['name']) . "</td>";
                                echo "<td>" . htmlspecialchars($prod['category']) . "</td>";
                                echo "<td class='text-primary'>" . $supplier_display . "</td>";
                                echo "<td>$" . number_format($prod['cost_price'], 2) . "</td>";
                                echo "<td>$" . number_format($prod['selling_price'], 2) . "</td>";
                                echo "<td class='text-center $stock_class' style='font-size: 1.1em;'>" . $prod['stock_qty'] . "</td>";
                                echo "</tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php include('includes/footer.php'); ?>

<script>
$(document).ready(function() {
    $('#stockTable').DataTable({
        "columnDefs": [
            // "targets": [0, 4, 5, 6] មានន័យថា ID, Cost, Price, Stock
            // "searchable": false មានន័យថា មិនអនុញ្ញាតឱ្យ Search លើជួរឈរទាំងនេះទេ
            { "searchable": false, "targets": [0, 4, 5, 6] },
            
            // "targets": [1, 2, 3] មានន័យថា Name, Category, Supplier
            // "searchable": true អនុញ្ញាតឱ្យ Search បាន
            { "searchable": true, "targets": [1, 2, 3] }
        ]
    });
});
</script>