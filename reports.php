<?php
// reports.php
session_start();
include('includes/db_connect.php');

// Security Check
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

// 1. HANDLE INPUTS
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date   = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
$view       = isset($_GET['view']) ? $_GET['view'] : 'sales'; // Default view is 'sales'

include('includes/header.php'); 
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Reports</h1>
    </div>

    <div class="card shadow mb-4 d-print-none">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Options</h6>
        </div>
        <div class="card-body">
            <form action="reports.php" method="GET" class="form-inline">
                <input type="hidden" name="view" value="<?php echo $view; ?>">
                
                <label class="mr-2 font-weight-bold">Start Date:</label>
                <input type="date" name="start_date" class="form-control mr-3" value="<?php echo $start_date; ?>" required>
                
                <label class="mr-2 font-weight-bold">End Date:</label>
                <input type="date" name="end_date" class="form-control mr-3" value="<?php echo $end_date; ?>" required>
                
                <button type="submit" class="btn btn-primary shadow-sm">
                    <i class="fas fa-filter fa-sm"></i> Apply Filter
                </button>
                
                <button type="button" onclick="window.print()" class="btn btn-secondary ml-3 shadow-sm">
                    <i class="fas fa-print fa-sm"></i> Print
                </button>
            </form>
        </div>
    </div>

    <div class="mb-4 d-print-none">
        <div class="btn-group shadow-sm" role="group">
            <a href="reports.php?view=sales&start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>" 
               class="btn <?php echo ($view == 'sales') ? 'btn-primary' : 'btn-outline-primary bg-white'; ?>">
               <i class="fas fa-list"></i> Sales History
            </a>
            <a href="reports.php?view=products&start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>" 
               class="btn <?php echo ($view == 'products') ? 'btn-success' : 'btn-outline-success bg-white'; ?>">
               <i class="fas fa-box-open"></i> Top Selling Products
            </a>
            <a href="reports.php?view=customers&start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>" 
               class="btn <?php echo ($view == 'customers') ? 'btn-info' : 'btn-outline-info bg-white'; ?>">
               <i class="fas fa-users"></i> Top Customers
            </a>
        </div>
    </div>

    <?php if ($view == 'sales'): ?>
        <?php
        $grand_total_sales = 0;
        $total_discounts_given = 0;
        $reports = [];

        $sql = "SELECT 
                    s.id AS invoice_id, 
                    s.sale_date, 
                    s.total_amount, 
                    s.discount_total,
                    c.name AS customer_name,
                    u.username AS staff_name,
                    GROUP_CONCAT(CONCAT(p.name, ' (x', si.quantity, ')') SEPARATOR '<br>') AS product_details
                FROM sales s
                JOIN customers c ON s.customer_id = c.id
                JOIN users u ON s.user_id = u.id
                JOIN sale_items si ON s.id = si.sale_id
                JOIN products p ON si.product_id = p.id
                WHERE s.sale_date BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'
                GROUP BY s.id
                ORDER BY s.sale_date DESC";

        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $reports[] = $row;
                $grand_total_sales += $row['total_amount'];
                $total_discounts_given += $row['discount_total'];
            }
        }
        ?>
        
        <div class="row mb-4 d-print-none">
            <div class="col-md-6">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Sales (Collected)</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?php echo number_format($grand_total_sales, 2); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Total Discounts Given</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">$<?php echo number_format($total_discounts_given, 2); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-print-none"><h6 class="m-0 font-weight-bold text-primary">Detailed Sales List</h6></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>Invoice ID</th>
                                <th>Date & Time</th>
                                <th>Customer</th>
                                <th>Items & Qty</th> 
                                <th class="text-secondary">Price</th>
                                <th>Seller</th>
                                <th class="text-danger">Discount</th>
                                <th class="text-primary">Paid Amount</th>
                                <th class="text-center d-print-none" style="min-width: 100px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($reports)): ?>
                                <?php foreach($reports as $report): 
                                    $original_price = $report['total_amount'] + $report['discount_total'];
                                ?>
                                <tr id="row-<?php echo $report['invoice_id']; ?>">
                                    <td><?php echo $report['invoice_id']; ?></td>
                                    <td><?php echo date('Y-m-d H:i', strtotime($report['sale_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($report['customer_name']); ?></td>
                                    <td style="font-size: 0.9rem;"><?php echo $report['product_details']; ?></td>
                                    <td class="font-weight-bold text-secondary">$<?php echo number_format($original_price, 2); ?></td>
                                    <td><?php echo htmlspecialchars($report['staff_name']); ?></td>
                                    <td class="text-danger">-$<?php echo number_format($report['discount_total'], 2); ?></td>
                                    <td class="font-weight-bold text-primary">$<?php echo number_format($report['total_amount'], 2); ?></td>
                                    
                                    <td class="text-center d-print-none">
                                        <a href="invoice_print.php?id=<?php echo $report['invoice_id']; ?>" target="_blank" class="btn btn-sm btn-info btn-circle shadow-sm mr-1" title="Print Invoice">
                                            <i class="fas fa-print"></i>
                                        </a>

                                        <?php if ($_SESSION['role'] === 'admin'): ?>
                                        <button type="button" class="btn btn-sm btn-danger btn-circle shadow-sm delete-btn" 
                                                data-id="<?php echo $report['invoice_id']; ?>" title="Delete Sale">
                                                <i class="fas fa-trash"></i>
                                        </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="9" class="text-center">No sales found for this period.</td></tr>
                            <?php endif; ?>
                        </tbody>
                        <?php if (!empty($reports)): ?>
                        <tfoot>
                            <tr class="font-weight-bold bg-light">
                                <td colspan="6" class="text-right text-uppercase">Grand Totals:</td>
                                <td class="text-danger">-$<?php echo number_format($total_discounts_given, 2); ?></td>
                                <td class="text-success h6 font-weight-bold">$<?php echo number_format($grand_total_sales, 2); ?></td>
                                <td class="d-print-none"></td>
                            </tr>
                        </tfoot>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>

    <?php elseif ($view == 'products'): ?>
        
        <div class="card shadow mb-4 border-top-success">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success">Top Selling Products (Ranked by Qty)</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" width="100%">
                        <thead class="bg-success text-white">
                            <tr>
                                <th>Rank</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th class="text-center">Qty Sold</th>
                                <th class="text-right">Total Revenue Generated</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $has_subtotal = false;
                            $check_col = $conn->query("SHOW COLUMNS FROM sale_items LIKE 'subtotal'");
                            if($check_col->num_rows > 0) $has_subtotal = true;

                            $revenue_col = $has_subtotal ? "SUM(si.subtotal)" : "SUM(si.quantity * p.selling_price)";

                            $prod_sql = "SELECT p.name, p.category, 
                                                SUM(si.quantity) as total_qty, 
                                                $revenue_col as total_revenue
                                         FROM sale_items si
                                         JOIN sales s ON si.sale_id = s.id
                                         JOIN products p ON si.product_id = p.id
                                         WHERE s.sale_date BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'
                                         GROUP BY p.id
                                         ORDER BY total_qty DESC";
                            
                            $prod_res = $conn->query($prod_sql);
                            
                            if ($prod_res && $prod_res->num_rows > 0) {
                                $rank = 1;
                                while($p = $prod_res->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $rank++ . "</td>";
                                    echo "<td class='font-weight-bold'>" . htmlspecialchars($p['name']) . "</td>";
                                    echo "<td>" . htmlspecialchars($p['category']) . "</td>";
                                    echo "<td class='text-center font-weight-bold' style='font-size:1.1em;'>" . $p['total_qty'] . "</td>";
                                    echo "<td class='text-right text-success'>$" . number_format($p['total_revenue'], 2) . "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center'>No product sales found in this date range.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <?php elseif ($view == 'customers'): ?>
        
        <div class="card shadow mb-4 border-top-info">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-info">Top Customers (Ranked by Spending)</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" width="100%">
                        <thead class="bg-info text-white">
                            <tr>
                                <th>Rank</th>
                                <th>Customer Name</th>
                                <th>Phone Number</th>
                                <th class="text-center">Total Invoices</th>
                                <th class="text-right">Total Spent ($)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $cust_sql = "SELECT c.name, c.phone, 
                                                COUNT(s.id) as total_invoices, 
                                                SUM(s.total_amount) as total_spent
                                         FROM sales s
                                         JOIN customers c ON s.customer_id = c.id
                                         WHERE s.sale_date BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'
                                         GROUP BY s.customer_id
                                         ORDER BY total_spent DESC";
                            
                            $cust_res = $conn->query($cust_sql);
                            
                            if ($cust_res && $cust_res->num_rows > 0) {
                                $rank = 1;
                                while($c = $cust_res->fetch_assoc()) {
                                    $c_name = $c['name'] ? htmlspecialchars($c['name']) : 'General Customer';
                                    echo "<tr>";
                                    echo "<td>" . $rank++ . "</td>";
                                    echo "<td class='font-weight-bold'>" . $c_name . "</td>";
                                    echo "<td>" . htmlspecialchars($c['phone']) . "</td>";
                                    echo "<td class='text-center'>" . $c['total_invoices'] . "</td>";
                                    echo "<td class='text-right text-primary font-weight-bold'>$" . number_format($c['total_spent'], 2) . "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center'>No customer data found in this date range.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <?php endif; ?>
</div>

<style>
@media print {
    .sidebar, .navbar, .card-header, .form-inline, .btn, footer, .d-print-none { 
        display: none !important; 
    }
    #content-wrapper, .container-fluid, .card, .card-body { 
        width: 100% !important; 
        margin: 0 !important; 
        padding: 0 !important; 
        border: none !important; 
        box-shadow: none !important; 
    }
    body, table, th, td { 
        color: #000 !important; 
        background-color: #fff !important; 
    }
    /* Hide summary cards in print */
    .row.mb-4.d-print-none {
        display: none !important;
    }
    h1, h5 { text-align: center; margin-bottom: 20px; }
}
</style>

<?php include('includes/footer.php'); ?>

<script>
$(document).ready(function() {
    $('.delete-btn').on('click', function() {
        var saleId = $(this).data('id');
        var row = $('#row-' + saleId);

        if (confirm('Delete Invoice #' + saleId + '? This will restore stock.')) {
            $.ajax({
                url: 'sale_delete.php',
                type: 'GET',
                data: { id: saleId, ajax: 1 },
                success: function(response) {
                    if (response.trim() === "success") {
                        row.fadeOut(500, function() { $(this).remove(); });
                    } else {
                        alert('Error: ' + response);
                    }
                },
                error: function() { alert('Server error.'); }
            });
        }
    });
});
</script>