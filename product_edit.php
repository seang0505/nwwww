<?php
// product_edit.php
session_start();
include('includes/db_connect.php');

// --- KAE TRENG NIS ---
if (!isset($_SESSION['logged_in'])) {
    header("Location: index.php");
    exit;
}
// ... កូដនៅសល់ទុកដដែល

$product_id = (int)$_GET['id']; 

// 1. Fetch the existing product data
$sql = "SELECT * FROM products WHERE id = $product_id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    $_SESSION['error'] = "Product ID $product_id not found.";
    header("Location: products.php");
    exit;
}

$product = $result->fetch_assoc(); 

// 2. Fetch all suppliers for the dropdown
$suppliers_result = $conn->query("SELECT id, name FROM suppliers ORDER BY name ASC");

// 3. Fetch Categories for the dropdown (NEW)
$categories_sql = "SELECT DISTINCT category FROM products WHERE is_deleted = 0 AND category != '' ORDER BY category ASC";
$categories_result = $conn->query($categories_sql);

include('includes/header.php'); 
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Product: <?php echo htmlspecialchars($product['name']); ?></h1>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
       <form action="product_process.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="edit"> 
            <input type="hidden" name="id" value="<?php echo $product['id']; ?>"> 
            <input type="hidden" name="stock_qty" value="<?php echo $product['stock_qty']; ?>">

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold text-primary">Supplier</label>
                <div class="col-sm-9">
                    <select class="form-control" name="supplier_id">
                        <option value="">-- Select Supplier --</option>
                        <?php 
                        if ($suppliers_result->num_rows > 0) {
                            while($sup = $suppliers_result->fetch_assoc()) {
                                $selected = ($sup['id'] == $product['supplier_id']) ? 'selected' : '';
                                echo "<option value='" . $sup['id'] . "' $selected>" . htmlspecialchars($sup['name']) . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold">Category</label>
                <div class="col-sm-9">
                    <select class="form-control" id="categorySelect" onchange="toggleCategoryInput()">
                        <option value="">-- Select Category --</option>
                        <?php 
                        if ($categories_result->num_rows > 0) {
                            while($cat = $categories_result->fetch_assoc()) {
                                // ពិនិត្យមើលថាតើ Category មួយណាត្រូវនឹងផលិតផលបច្ចុប្បន្ន
                                $selected = ($cat['category'] == $product['category']) ? 'selected' : '';
                                echo "<option value='" . htmlspecialchars($cat['category']) . "' $selected>" . htmlspecialchars($cat['category']) . "</option>";
                            }
                        }
                        ?>
                        <option value="NEW_CATEGORY_OPTION" class="font-weight-bold text-primary">+ Type New Category...</option>
                    </select>

                    <input type="text" class="form-control mt-2" name="category" id="categoryInput" 
                           placeholder="Type the new category name here..." style="display: none;" disabled>
                </div>
            </div>
            
            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold">Product Name</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="name" 
                           value="<?php echo htmlspecialchars($product['name']); ?>" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold text-danger">Cost Price ($)</label>
                <div class="col-sm-9">
                    <input type="number" step="0.01" class="form-control" name="cost_price" 
                           value="<?php echo number_format($product['cost_price'], 2, '.', ''); ?>" 
                           placeholder="Price you bought it for" required>
                </div>
            </div>
            
            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold text-success">Selling Price ($)</label>
                <div class="col-sm-9">
                    <?php 
                        $display_price = ($product['selling_price'] > 0) ? $product['selling_price'] : $product['price'];
                    ?>
                    <input type="number" step="0.01" class="form-control" name="selling_price" 
                           value="<?php echo number_format($display_price, 2, '.', ''); ?>" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold">Current Stock</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" value="<?php echo $product['stock_qty']; ?>" disabled style="background-color: #eaecf4;">
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i> Stock cannot be edited here. To add stock, please use "Buy Stock (Purchase)".
                    </small>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold">Current Image</label>
                <div class="col-sm-9">
                    <?php if (!empty($product['image_path'])): ?>
                        <img src="<?php echo htmlspecialchars($product['image_path']); ?>" 
                             class="img-thumbnail" style="max-height: 150px;">
                    <?php else: ?>
                        <p class="text-muted mt-2">No image uploaded.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold">Change Image</label>
                <div class="col-sm-9">
                    <input type="file" class="form-control-file" name="product_image" accept="image/*">
                    <small class="text-muted">Leave empty to keep the current image.</small>
                </div>
            </div>

            <hr>
            <div class="form-group row">
                <div class="col-sm-9 offset-sm-3">
                    <button type="submit" class="btn btn-primary shadow-sm">
                        <i class="fas fa-save fa-sm"></i> Update Product
                    </button>
                    <a href="products.php" class="btn btn-secondary shadow-sm">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php 
include('includes/footer.php'); 
$conn->close();
?>

<script>
function toggleCategoryInput() {
    var selectBox = document.getElementById("categorySelect");
    var inputBox = document.getElementById("categoryInput");
    
    if (selectBox.value === "NEW_CATEGORY_OPTION") {
        // បើជ្រើសរើស "Type New Category" បង្ហាញប្រអប់ Input
        inputBox.style.display = "block";
        inputBox.disabled = false;
        inputBox.value = ""; 
        inputBox.focus();
        
        // ដក name ចេញពី Select ដើម្បីកុំអោយវាបញ្ជូនតម្លៃទៅ Server
        selectBox.removeAttribute("name");
    } else {
        // បើជ្រើសរើស Category ចាស់ លាក់ប្រអប់ Input
        inputBox.style.display = "none";
        inputBox.disabled = true;
        
        // ដាក់ name ចូល Select វិញ
        selectBox.setAttribute("name", "category");
    }
}

// ពេលបើកទំព័រភ្លាម កំណត់អោយ Select មានឈ្មោះថា category
window.onload = function() {
    document.getElementById("categorySelect").setAttribute("name", "category");
};
</script>