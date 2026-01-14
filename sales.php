<?php
session_start();
include('includes/db_connect.php');

// Security Check: Both Admin and Staff can make sales
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

// Fetch lists for the dropdowns
$customers_result = $conn->query("SELECT id, name, phone FROM customers ORDER BY name ASC");

// --- FIXED QUERY: Now selecting 'selling_price' instead of 'price' ---
// We also fetch 'cost_price' in case you want to calculate profit later
$products_result = $conn->query("SELECT id, name, selling_price, stock_qty FROM products WHERE stock_qty > 0 AND is_deleted = 0 ORDER BY name ASC");

include('includes/header.php'); 
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">New Sales Transaction</h1>
</div>

<form action="sales_process.php" method="POST">
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="font-weight-bold">Select Customer:</label>
                    <select name="customer_id" class="form-control" required>
                        <option value="">-- Select or Add Customer --</option>
                        <?php if ($customers_result): 
                            while ($row = $customers_result->fetch_assoc()): ?>
                                <option value="<?php echo $row['id']; ?>">
                                    <?php echo htmlspecialchars($row['name']) . " (" . htmlspecialchars($row['phone']) . ")"; ?>
                                </option>
                        <?php endwhile; endif; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="font-weight-bold">Staff/Sales Person:</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" disabled>
                    <input type="hidden" name="user_id" value="<?php echo $_SESSION['user_id']; ?>">
                </div>
            </div>

            <hr class="sidebar-divider">
            <h5 class="mb-3">Products to Sell</h5>

            <div class="table-responsive" style="max-height: 450px; overflow-y: auto; border: 1px solid #e3e6f0; border-radius: 5px;">
                <table class="table table-bordered mb-0" id="productTable">
                    <thead class="bg-light sticky-top">
                        <tr>
                            <th width="30%">Product</th>
                            <th width="10%">Stock</th>
                            <th width="15%">Price ($)</th>
                            <th width="10%">Qty</th>
                            <th width="15%">Disc ($)</th>
                            <th width="15%">Total ($)</th>
                            <th width="5%">Action</th>
                        </tr>
                    </thead>
                    <tbody id="product-list">
                        <tr class="product-row">
                            <td>
                                <select name="product_id[]" class="form-control product-select" required>
                                    <option value="">-- Select Product --</option>
                                    <?php 
                                    if ($products_result) {
                                        $products_result->data_seek(0);
                                        while ($row = $products_result->fetch_assoc()): 
                                    ?>
                                        <option value="<?php echo $row['id']; ?>" data-price="<?php echo $row['selling_price']; ?>" data-stock="<?php echo $row['stock_qty']; ?>">
                                            <?php echo htmlspecialchars($row['name']); ?>
                                        </option>
                                    <?php endwhile; } ?>
                                </select>
                            </td>
                            <td><input type="text" class="form-control stock-display" readonly placeholder="0"></td>
                            <td>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text">$</span></div>
                                    <input type="text" class="form-control price-display" readonly placeholder="0.00">
                                </div>
                            </td>
                            <td><input type="number" name="quantity[]" class="form-control qty-input" min="1" value="1" required></td>
                            <td>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text">$</span></div>
                                    <input type="number" name="discount[]" class="form-control discount-input" step="0.01" value="0.00" min="0">
                                </div>
                            </td>
                            <td>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text">$</span></div>
                                    <input type="text" class="form-control line-total" readonly value="0.00">
                                </div>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <button type="button" id="addRow" class="btn btn-success btn-sm mt-3">
                <i class="fas fa-plus"></i> Add Another Product
            </button>

            <div class="row mt-4">
                <div class="col-12 text-center">
                    <button type="submit" class="btn btn-primary btn-lg px-5 shadow">Confirm Transaction</button>
                </div>
            </div>
        </div>
    </div>
</form>

<?php include('includes/footer.php'); ?>

<script>
$(document).ready(function() {
    // Function to calculate individual row total
    function calculateRowTotal(row) {
        var price = parseFloat(row.find('.price-display').val()) || 0;
        var qty = parseInt(row.find('.qty-input').val()) || 0;
        var discount = parseFloat(row.find('.discount-input').val()) || 0;
        
        var total = (price * qty) - discount;
        // Prevent negative totals
        if(total < 0) total = 0;
        
        row.find('.line-total').val(total.toFixed(2));
    }

    // Add new row logic
    $("#addRow").click(function() {
        var newRow = $("#product-list tr:first").clone();
        newRow.find('input').val('');
        newRow.find('.qty-input').val('1');
        newRow.find('.discount-input').val('0.00');
        newRow.find('.line-total').val('0.00');
        newRow.find('.product-select').val('');
        $("#product-list").append(newRow);
    });

    // Remove row logic
    $(document).on('click', '.remove-row', function() {
        if ($("#product-list tr").length > 1) {
            $(this).closest('tr').remove();
        } else {
            alert("At least one product is required.");
        }
    });

    // When product selection changes
    $(document).on('change', '.product-select', function() {
        var selected = $(this).find(':selected');
        var price = selected.data('price') || 0;
        var stock = selected.data('stock') || 0;
        
        var row = $(this).closest('tr');
        row.find('.price-display').val(parseFloat(price).toFixed(2));
        row.find('.stock-display').val(stock);
        row.find('.qty-input').attr('max', stock);
        calculateRowTotal(row);
    });

    // When Quantity or Discount values change
    $(document).on('input', '.qty-input, .discount-input', function() {
        calculateRowTotal($(this).closest('tr'));
    });
});
</script>