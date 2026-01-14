<?php
// products.php
session_start();
include('includes/db_connect.php');

// --- SECURITY CHECK UPDATED ---
// កែពីការអនុញ្ញាតតែ Admin មកជាអនុញ្ញាតឱ្យគ្រប់គ្នាដែលបាន Login
if (!isset($_SESSION['logged_in'])) {
    header("Location: index.php");
    exit;
}

// --- QUERY TO FETCH PRODUCTS ---
$sql = "SELECT p.*, s.name AS supplier_name 
        FROM products p 
        LEFT JOIN suppliers s ON p.supplier_id = s.id 
        WHERE p.is_deleted = 0 
        ORDER BY p.id ASC";

$result = $conn->query($sql);

include('includes/header.php'); 
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Product Management</h1>
    <a href="product_add.php" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Add New Product
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Current Inventory</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>ID</th>
                        <th class="text-center">Image</th>
                        <th>Supplier</th>
                        <th>Category</th>
                        <th>Name</th>
                        <th class="text-danger">Cost Price</th> 
                        <th class="text-success">Selling Price</th> 
                        <th>Stock Qty</th>
                        <th style="min-width: 140px;">Actions</th> 
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            // Low stock alert color
                            $row_class = ($row['stock_qty'] < 10) ? 'table-warning' : ''; 
                            
                            echo "<tr class='$row_class'>";
                            
                            // ID Column
                            $prof_id = sprintf('%04d', $row['id']); 
                            echo "<td class='font-weight-bold text-gray-700'>#" . $prof_id . "</td>";
                            
                            // Image Column
                            echo "<td class='text-center'>";
                            if (!empty($row['image_path'])) {
                                $img_url = htmlspecialchars($row['image_path']);
                                $product_name = htmlspecialchars($row['name']);
                                echo "<a href='javascript:void(0);' class='open-image' data-img='$img_url' data-title='$product_name'>
                                        <img src='$img_url' alt='Product' 
                                             style='width: 50px; height: 50px; object-fit: contain; cursor: pointer; border-radius: 5px; background: #f8f9fc; padding: 2px; border: 1px solid #ddd;'>
                                      </a>";
                            } else {
                                echo "<small class='text-muted'>No Img</small>";
                            }
                            echo "</td>";
                            
                            // Supplier Column
                            $supplier_display = !empty($row['supplier_name']) ? htmlspecialchars($row['supplier_name']) : '<span class="text-muted small">N/A</span>';
                            echo "<td class='text-primary font-weight-bold'>" . $supplier_display . "</td>";

                            echo "<td>" . htmlspecialchars($row['category']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                            echo "<td class='text-danger font-weight-bold'>$" . number_format($row['cost_price'], 2) . "</td>";
                            echo "<td class='text-success font-weight-bold'>$" . number_format($row['selling_price'], 2) . "</td>";
                            echo "<td>" . $row['stock_qty'] . "</td>";
                            
                            echo "<td>";
                            
                            // 1. VIEW BUTTON
                            echo "<button type='button' class='btn btn-success btn-circle btn-sm view-btn shadow-sm mr-1' 
                                    data-name='".htmlspecialchars($row['name'], ENT_QUOTES)."'
                                    data-category='".htmlspecialchars($row['category'], ENT_QUOTES)."'
                                    data-cost='".number_format($row['cost_price'], 2)."'
                                    data-sell='".number_format($row['selling_price'], 2)."'
                                    data-stock='".$row['stock_qty']."'
                                    data-image='".htmlspecialchars($row['image_path'])."'
                                    title='View Details'>
                                    <i class='fas fa-eye'></i>
                                  </button>";

                            // 2. Edit Button
                            echo "<a href='product_edit.php?id=" . $row['id'] . "' class='btn btn-info btn-circle btn-sm shadow-sm mr-1' title='Edit'><i class='fas fa-edit'></i></a>";
                            
                            // 3. Delete Button
                            echo "<a href='product_delete.php?id=" . $row['id'] . "' class='btn btn-danger btn-circle btn-sm shadow-sm' onclick=\"return confirm('Are you sure you want to delete this product?');\" title='Delete'><i class='fas fa-trash'></i></a>";
                            
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='9' class='text-center'>No products found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Image Preview</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center bg-white">
                <img src="" id="modalImage" class="img-fluid rounded shadow" style="max-height: 500px;">
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="viewProductModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Product Details</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-5 text-center mb-3">
                        <img id="view_image" src="" class="img-fluid rounded shadow-sm border" style="max-height: 200px; width: 100%; object-fit: contain;">
                        <p id="view_no_image" class="text-muted mt-3" style="display:none;">No Image Available</p>
                    </div>
                    
                    <div class="col-md-7">
                        <h4 id="view_name" class="font-weight-bold text-gray-800"></h4>
                        <span id="view_category" class="badge badge-secondary mb-3" style="font-size: 0.9rem;"></span>
                        <hr>
                        <div class="row mb-2">
                            <div class="col-5 font-weight-bold">Cost Price:</div>
                            <div class="col-7 text-danger font-weight-bold">$<span id="view_cost"></span></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-5 font-weight-bold">Selling Price:</div>
                            <div class="col-7 text-success font-weight-bold">$<span id="view_sell"></span></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-5 font-weight-bold">Stock:</div>
                            <div class="col-7"><span id="view_stock" class="font-weight-bold text-dark"></span> units</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php 
include('includes/footer.php'); 
$conn->close();
?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    
    // 1. Script for Image Preview
    $(document).on('click', '.open-image', function() {
        var imageSrc = $(this).data('img');
        var title = $(this).data('title');
        
        $('#modalTitle').text(title);
        $('#modalImage').attr('src', imageSrc);
        $('#imageModal').modal('show');
    });

    // 2. Script for View Details Button
    $(document).on('click', '.view-btn', function() {
        var name = $(this).data('name');
        var category = $(this).data('category');
        var cost = $(this).data('cost');
        var sell = $(this).data('sell');
        var stock = $(this).data('stock');
        var image = $(this).data('image');

        $('#view_name').text(name);
        $('#view_category').text(category);
        $('#view_cost').text(cost);
        $('#view_sell').text(sell);
        $('#view_stock').text(stock);

        if(image && image !== '') {
            $('#view_image').attr('src', image).show();
            $('#view_no_image').hide();
        } else {
            $('#view_image').hide();
            $('#view_no_image').show();
        }

        $('#viewProductModal').modal('show');
    });

});
</script>