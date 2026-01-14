<?php
// purchases.php
session_start();
include('includes/db_connect.php');

// Security Check
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

include('includes/header.php');

$sql = "SELECT p.*, s.name as supplier_name, u.username 
        FROM purchases p 
        JOIN suppliers s ON p.supplier_id = s.id 
        JOIN users u ON p.user_id = u.id 
        ORDER BY p.purchase_date DESC";
$result = $conn->query($sql);
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Purchase History (Stock In)</h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="bg-light">
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Supplier</th>
                        <th>Total Amount</th>
                        <th>Buyer</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo date('Y-m-d H:i', strtotime($row['purchase_date'])); ?></td>
                        <td><?php echo htmlspecialchars($row['supplier_name']); ?></td>
                        <td class="text-success font-weight-bold">$<?php echo number_format($row['total_amount'], 2); ?></td>
                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                        <td>
                            <button class="btn btn-info btn-sm shadow-sm" type="button" data-toggle="collapse" data-target="#details<?php echo $row['id']; ?>" aria-expanded="false">
                                <i class="fas fa-eye"></i> View Items
                            </button>
                        </td>
                    </tr>
                    <tr id="details<?php echo $row['id']; ?>" class="collapse">
                        <td colspan="6" class="bg-light p-3">
                            <h6 class="font-weight-bold text-primary">Items Purchased:</h6>
                            <ul class="list-group">
                            <?php
                                $pid = $row['id'];
                                $items_sql = "SELECT pi.*, pr.name 
                                              FROM purchase_items pi 
                                              JOIN products pr ON pi.product_id = pr.id 
                                              WHERE purchase_id = $pid";
                                $items = $conn->query($items_sql);
                                
                                if($items->num_rows > 0) {
                                    while($item = $items->fetch_assoc()){
                                        echo "<li class='list-group-item d-flex justify-content-between align-items-center'>
                                                <span>" . htmlspecialchars($item['name']) . "</span>
                                                <span>
                                                    Qty: <strong>" . $item['quantity'] . "</strong> | 
                                                    Cost: <strong>$" . number_format($item['unit_cost'], 2) . "</strong>
                                                </span>
                                              </li>";
                                    }
                                } else {
                                    echo "<li class='list-group-item text-danger'>No items found for this record.</li>";
                                }
                            ?>
                            </ul>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>