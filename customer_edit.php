<?php
session_start();
include('includes/db_connect.php');

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || !isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$customer_id = (int)$_GET['id'];

// 1. Fetch the existing customer data
$sql = "SELECT id, name, phone FROM customers WHERE id = $customer_id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    $_SESSION['error'] = "Customer ID $customer_id not found.";
    header("Location: customers.php");
    exit;
}

$customer = $result->fetch_assoc();

include('includes/header.php'); 
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Customer: <?php echo htmlspecialchars($customer['name']); ?></h1>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="customer_process.php" method="POST">
            <input type="hidden" name="action" value="edit"> 
            <input type="hidden" name="id" value="<?php echo $customer['id']; ?>"> 
            
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Customer Name</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="name" 
                           value="<?php echo htmlspecialchars($customer['name']); ?>" required>
                </div>
            </div>
            
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Phone Number</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="phone" 
                           value="<?php echo htmlspecialchars($customer['phone']); ?>" required>
                </div>
            </div>

            <div class="form-group row">
                <div class="col-sm-9 offset-sm-3">
                    <button type="submit" class="btn btn-success">Update Customer</button>
                    <a href="customers.php" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php 
include('includes/footer.php'); 
$conn->close();
?>