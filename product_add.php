<?php
// product_add.php
session_start();
include('includes/db_connect.php');

// --- KAE TRENG NIS (Security Check) ---
// ដក role != 'admin' ចេញ
if (!isset($_SESSION['logged_in'])) {
    header("Location: index.php");
    exit;
}
// ... កូដនៅសល់ទុកដដែល
include('includes/db_connect.php');

// --- 1. FETCH CATEGORIES ---
$categories_sql = "SELECT DISTINCT category FROM products WHERE is_deleted = 0 AND category != '' ORDER BY category ASC";
$categories_result = $conn->query($categories_sql);

// --- 2. FETCH SUPPLIERS (NEW) ---
$suppliers_sql = "SELECT id, name FROM suppliers ORDER BY name ASC";
$suppliers_result = $conn->query($suppliers_sql);

include('includes/header.php'); 
?>

<?php if(isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
        <i class="fas fa-exclamation-circle mr-2"></i>
        <strong>Error:</strong> <?php echo $_SESSION['error']; ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Add New Product</h1>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="product_process.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="add"> 
            <input type="hidden" name="stock_qty" value="0"> 
            
            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold text-primary">Supplier</label>
                <div class="col-sm-9">
                    <select class="form-control" name="supplier_id" required>
                        <option value="">-- Select Supplier --</option>
                        <?php if ($suppliers_result->num_rows > 0): ?>
                            <?php while($sup = $suppliers_result->fetch_assoc()): ?>
                                <option value="<?php echo $sup['id']; ?>">
                                    <?php echo htmlspecialchars($sup['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <option value="" disabled>No suppliers found. Please add one in Supplier Management first.</option>
                        <?php endif; ?>
                    </select>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold">Category</label>
                <div class="col-sm-9">
                    <select class="form-control" id="categorySelect" onchange="toggleCategoryInput()">
                        <option value="">-- Select Existing Category --</option>
                        <?php if ($categories_result->num_rows > 0): ?>
                            <?php while($cat = $categories_result->fetch_assoc()): ?>
                                <option value="<?php echo htmlspecialchars($cat['category']); ?>">
                                    <?php echo htmlspecialchars($cat['category']); ?>
                                </option>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <option value="" disabled>No categories found</option>
                        <?php endif; ?>
                        <option value="NEW_CATEGORY_OPTION" class="font-weight-bold text-primary">+ Type New Category...</option>
                    </select>

                    <input type="text" class="form-control mt-2" name="category" id="categoryInput" 
                           placeholder="Type the new category name here..." style="display: none;" disabled>
                </div>
            </div>
            
            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold">Product Name</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="name" placeholder="Enter product name" required>
                </div>
            </div>
            
            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold text-danger">Cost Price ($)</label>
                <div class="col-sm-9">
                    <input type="number" step="0.01" class="form-control" name="cost_price" placeholder="How much you paid for it" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold text-success">Selling Price ($)</label>
                <div class="col-sm-9">
                    <input type="number" step="0.01" class="form-control" name="selling_price" placeholder="Price for customers" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold">Product Image</label>
                <div class="col-sm-9">
                    <input type="file" class="form-control-file" name="product_image" accept="image/*">
                </div>
            </div>

            <hr>
            <div class="form-group row">
                <div class="col-sm-9 offset-sm-3">
                    <button type="submit" class="btn btn-primary shadow-sm">
                        <i class="fas fa-save fa-sm"></i> Save Product
                    </button>
                    <a href="products.php" class="btn btn-secondary shadow-sm">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include('includes/footer.php'); ?>

<script>
function toggleCategoryInput() {
    var selectBox = document.getElementById("categorySelect");
    var inputBox = document.getElementById("categoryInput");
    
    if (selectBox.value === "NEW_CATEGORY_OPTION") {
        inputBox.style.display = "block";
        inputBox.disabled = false;
        inputBox.value = ""; 
        inputBox.focus();
        selectBox.removeAttribute("name");
    } else {
        inputBox.style.display = "none";
        inputBox.disabled = true;
        selectBox.setAttribute("name", "category");
    }
}
window.onload = function() {
    document.getElementById("categorySelect").setAttribute("name", "category");
};
</script>