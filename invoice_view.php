<?php
session_start();
include('includes/db_connect.php');

// Security Check: Must be logged in to view invoices
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

$sale_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($sale_id == 0) {
    $_SESSION['error'] = "No Invoice ID provided.";
    header("Location: reports.php");
    exit;
}

// 1. Fetch Main Invoice Details (Including the new discount_total)
$main_sql = "SELECT 
                s.sale_date, s.total_amount, s.discount_total,
                c.name AS customer_name, c.phone AS customer_phone,
                u.username AS staff_name
             FROM sales s
             JOIN customers c ON s.customer_id = c.id
             JOIN users u ON s.user_id = u.id
             WHERE s.id = $sale_id";

$main_result = $conn->query($main_sql);

if (!$main_result || $main_result->num_rows == 0) {
    $_SESSION['error'] = "Invoice #$sale_id not found.";
    header("Location: reports.php");
    exit;
}

$invoice = $main_result->fetch_assoc();

// 2. Fetch Invoice Items
$items_sql = "SELECT 
                si.quantity, si.unit_price,
                p.name AS product_name, p.category
              FROM sale_items si
              JOIN products p ON si.product_id = p.id
              WHERE si.sale_id = $sale_id";

$items_result = $conn->query($items_sql);
$items_list = [];
while($item = $items_result->fetch_assoc()) {
    $items_list[] = $item;
}

include('includes/header.php'); 
?>

<style>
@media print {
    /* HIDE SUCCESS MESSAGES AND BUTTONS ON PRINT */
    .alert, .alert-success, .btn, .d-sm-flex, .text-center.mt-4, .sidebar, .navbar {
        display: none !important;
    }
    
    body, h1, h6, p, table, th, td, strong {
        color: #000 !important;
    }
    
    .card, .shadow, .border {
        box-shadow: none !important;
        border: none !important;
        margin: 0 !important;
    }
    
    .card-header {
        background: #fff !important;
        color: #000 !important;
        border-bottom: 1px solid #dee2e6 !important;
    }

    #wrapper, #content-wrapper {
        width: 100% !important;
        margin: 0 !important;
    }
    
    table {
        width: 100% !important;
        border-collapse: collapse !important;
    }
}
</style>

<div class="container-fluid">

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-success alert-dismissible fade show shadow" role="alert">
            <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Invoice #<?php echo $sale_id; ?></h1>
        <button onclick="window.print()" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-print fa-sm text-white-50"></i> Print Invoice
        </button>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary text-white">
            <h6 class="m-0 font-weight-bold">Transaction Details</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-6">
                    <strong>Invoice Date:</strong> <?php echo date('Y-m-d H:i:s', strtotime($invoice['sale_date'])); ?><br>
                    <strong>Processed By:</strong> <?php echo htmlspecialchars($invoice['staff_name']); ?>
                </div>
                <div class="col-sm-6 text-md-right">
                    <strong>Customer:</strong> <?php echo htmlspecialchars($invoice['customer_name']); ?><br>
                    <strong>Phone:</strong> <?php echo htmlspecialchars($invoice['customer_phone']); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Products Sold</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price/Unit</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $item_counter = 1;
                        foreach($items_list as $item): 
                            $line_total = $item['quantity'] * $item['unit_price'];
                        ?>
                        <tr>
                            <td><?php echo $item_counter++; ?></td>
                            <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                            <td><?php echo htmlspecialchars($item['category']); ?></td>
                            <td>$<?php echo number_format($item['unit_price'], 2); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td>$<?php echo number_format($line_total, 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="bg-light">
                        <?php if ($invoice['discount_total'] > 0): ?>
                        <tr>
                            <th colspan="5" class="text-right text-danger">Total Discount</th>
                            <th class="text-danger">-$<?php echo number_format($invoice['discount_total'], 2); ?></th>
                        </tr>
                        <?php endif; ?>
                        <tr>
                            <th colspan="5" class="text-right h5 font-weight-bold">GRAND TOTAL (PAID)</th>
                            <th class="h5 font-weight-bold text-primary">$<?php echo number_format($invoice['total_amount'], 2); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <p class="font-italic">Thank You for Shopping at the Computer Shop!</p>
        
        <?php
        $back_url = "reports.php?view=1";
        if (isset($_GET['start']) && isset($_GET['end'])) {
            $back_url .= "&start_date=" . $_GET['start'] . "&end_date=" . $_GET['end'];
        }
        ?>
        <a href="<?php echo $back_url; ?>" class="btn btn-secondary shadow-sm no-print">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Reports
        </a>
    </div>

</div>

<?php 
include('includes/footer.php'); 
$conn->close();
?>