<?php
session_start();
include('includes/db_connect.php');

// Security Check: Both Admin and Staff can view customers
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

// Fetch all customers from the database
$sql = "SELECT id, name, phone FROM customers ORDER BY name ASC";
$result = $conn->query($sql);

include('includes/header.php'); 
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Customer Management</h1>
    <a href="customer_add.php" class="d-none d-sm-inline-block btn btn-sm btn-success shadow-sm">
        <i class="fas fa-user-plus fa-sm text-white-50"></i> Add New Customer
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Customer Records</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                            echo "<td>";
                            // Edit Button
                            echo "<a href='customer_edit.php?id=" . $row['id'] . "' class='btn btn-info btn-circle btn-sm'><i class='fas fa-edit'></i></a> ";
                            // Delete Button
                            echo "<a href='customer_delete.php?id=" . $row['id'] . "' class='btn btn-danger btn-circle btn-sm' onclick=\"return confirm('Are you sure you want to delete this customer?');\"><i class='fas fa-trash'></i></a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>No customers found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>



<?php 
include('includes/footer.php'); 
$conn->close();
?>

