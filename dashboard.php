<?php
// dashboard.php
session_start();
include('includes/db_connect.php');

// SECURITY CHECK
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

// 1. Fetch Today's Total Sales
$today = date('Y-m-d');

// កែតម្រូវ៖ ប្រើ total_amount ជំនួស final_amount
$sales_sql = "SELECT SUM(total_amount) as total_sales FROM sales WHERE DATE(sale_date) = '$today'";
$sales_result = $conn->query($sales_sql);

// ការពារ Error ប្រសិនបើ Query បរាជ័យ
if ($sales_result) {
    $total_sales = $sales_result->fetch_assoc()['total_sales'] ?? 0;
} else {
    $total_sales = 0; // បើរកមិនឃើញ ឬ Error ឱ្យស្មើសូន្យ
}

// 2. Fetch Total Product Count (Exclude deleted items)
$products_sql = "SELECT COUNT(id) AS total_products FROM products WHERE is_deleted = 0";
$products_result = $conn->query($products_sql);
$total_products = ($products_result) ? ($products_result->fetch_assoc()['total_products'] ?? 0) : 0;

// 3. Fetch Low Stock Items (Exclude deleted items)
$low_stock_threshold = 10; 
$low_stock_sql = "SELECT name, stock_qty FROM products 
                  WHERE stock_qty <= $low_stock_threshold 
                  AND is_deleted = 0 
                  ORDER BY stock_qty ASC";
$low_stock_result = $conn->query($low_stock_sql);
$low_stock_count = ($low_stock_result) ? $low_stock_result->num_rows : 0;

include('includes/header.php'); 
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard (Role: <?php echo ucfirst($_SESSION['role']); ?>)</h1>
</div>

<div class="row">

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Sales (Today)
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?php echo number_format($total_sales, 2); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Products
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_products; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-boxes fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-<?php echo ($low_stock_count > 0 ? 'warning' : 'info'); ?> shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Low Stock Alert (Threshold: <?php echo $low_stock_threshold; ?>)
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                           <?php echo $low_stock_count; ?> Item(s)
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php if ($low_stock_count > 0): ?>
<div class="row">
    <div class="col-xl-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-warning">
                <h6 class="m-0 font-weight-bold text-white">Low Stock Details</h6>
            </div>
            <div class="card-body">
                <?php while($row = $low_stock_result->fetch_assoc()): ?>
                    <p class="mb-1 text-danger">
                        <i class="fas fa-caret-right"></i> <?php echo htmlspecialchars($row['name']); ?>: <strong><?php echo $row['stock_qty']; ?> units left</strong>
                    </p>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php 
include('includes/footer.php'); 
$conn->close();
?>