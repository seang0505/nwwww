<?php
// purchase_add.php
session_start();
include('includes/db_connect.php');
include('includes/header.php');

// ទាញយកតែបញ្ជី Supplier ប៉ុណ្ណោះ (ផលិតផលនឹងទាញយកតាមក្រោយដោយ AJAX)
$suppliers = $conn->query("SELECT * FROM suppliers ORDER BY name ASC");
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Buy Stock (New Purchase)</h1>
    
    <form action="purchase_process.php" method="POST">
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label class="font-weight-bold text-primary">Select Supplier</label>
                        <select name="supplier_id" id="supplier_id" class="form-control" required>
                            <option value="">-- Select Supplier First --</option>
                            <?php while($s = $suppliers->fetch_assoc()): ?>
                                <option value="<?php echo $s['id']; ?>"><?php echo $s['name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                        <small class="text-muted">Products list will update based on this selection.</small>
                    </div>
                    <div class="col-md-6">
                        <label>Date</label>
                        <input type="text" class="form-control" value="<?php echo date('Y-m-d'); ?>" disabled>
                    </div>
                </div>

                <hr>
                
                <h5>Items to Purchase</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th width="30%">Product</th>
                                <th width="15%">Current Stock</th>
                                <th width="15%">Quantity to Buy</th>
                                <th width="20%">Unit Cost ($)</th>
                                <th width="15%">Total ($)</th>
                                <th width="5%">Action</th>
                            </tr>
                        </thead>
                        <tbody id="purchaseList">
                            </tbody>
                    </table>
                </div>
                
                <div class="alert alert-info text-center" id="emptyMsg">
                    Please select a supplier to see products.
                </div>

                <button type="button" id="addRow" class="btn btn-success btn-sm" style="display:none;">
                    <i class="fas fa-plus"></i> Add Another Item
                </button>
                
                <hr>
                <div class="text-right">
                    <a href="purchases.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary btn-lg shadow-sm">Confirm Purchase</button>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include('includes/footer.php'); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){
    var currentProducts = []; // កន្លែងទុកបញ្ជីផលិតផលបច្ចុប្បន្ន

    // 1. ពេលប្តូរ Supplier -> ទាញយកផលិតផលថ្មី
    $('#supplier_id').change(function(){
        var supplierId = $(this).val();
        
        // សម្អាតតារាងចាស់ចោល
        $('#purchaseList').empty();
        
        if(supplierId){
            $.ajax({
                url: 'ajax_get_products.php',
                type: 'GET',
                data: { supplier_id: supplierId },
                dataType: 'json',
                success: function(data){
                    currentProducts = data; // រក្សាទុកទិន្នន័យ
                    
                    if(currentProducts.length > 0){
                        $('#emptyMsg').hide();
                        $('#addRow').show();
                        // បន្ថែមជួរទីមួយដោយស្វ័យប្រវត្តិ
                        addNewRow();
                    } else {
                        $('#emptyMsg').text("No products found for this supplier. Please add products to this supplier first.").show();
                        $('#addRow').hide();
                    }
                },
                error: function(){
                    alert("Error fetching products!");
                }
            });
        } else {
            $('#emptyMsg').text("Please select a supplier to see products.").show();
            $('#addRow').hide();
            currentProducts = [];
        }
    });

    // 2. មុខងារបន្ថែមជួរថ្មី (Add Row)
    $('#addRow').click(function(){
        addNewRow();
    });

    function addNewRow(){
        var options = '<option value="">-- Select Product --</option>';
        
        // បង្កើត Option ពីទិន្នន័យដែលទាញបាន
        currentProducts.forEach(function(product){
            options += `<option value="${product.id}" data-stock="${product.stock_qty}" data-cost="${product.cost_price}">
                            ${product.name}
                        </option>`;
        });

        var html = `<tr>
                        <td>
                            <select name="product_id[]" class="form-control product-select" required>
                                ${options}
                            </select>
                        </td>
                        <td><input type="text" class="form-control stock-display" readonly style="background:#eaecf4;"></td>
                        <td><input type="number" name="quantity[]" class="form-control qty-input" min="1" value="1" required></td>
                        <td><input type="number" name="cost[]" class="form-control cost-input" step="0.01" required></td>
                        <td><input type="text" class="form-control line-total" readonly style="background:#eaecf4;"></td>
                        <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button></td>
                    </tr>`;
        
        $("#purchaseList").append(html);
    }

    // 3. មុខងារលុបជួរ (Remove Row)
    $(document).on('click', '.remove-row', function(){
        $(this).closest('tr').remove();
        if($('#purchaseList tr').length === 0){
             // បើលុបអស់ អាចបង្ហាញសារវិញ ឬបន្ថែមជួរថ្មីមួយ
             // នៅទីនេះខ្ញុំទុកទទេ
        }
    });

    // 4. ពេលជ្រើសរើសផលិតផល -> បង្ហាញស្តុក និងតម្លៃដើម
    $(document).on('change', '.product-select', function(){
        var selected = $(this).find(':selected');
        var stock = selected.data('stock');
        var cost = selected.data('cost');
        
        var row = $(this).closest('tr');
        row.find('.stock-display').val(stock);
        row.find('.cost-input').val(cost);
        calculateTotal(row);
    });

    // 5. គណនាតម្លៃសរុប (Qty * Cost)
    $(document).on('input', '.qty-input, .cost-input', function(){
        var row = $(this).closest('tr');
        calculateTotal(row);
    });

    function calculateTotal(row){
        var qty = parseFloat(row.find('.qty-input').val()) || 0;
        var cost = parseFloat(row.find('.cost-input').val()) || 0;
        var total = qty * cost;
        row.find('.line-total').val(total.toFixed(2));
    }
});
</script>