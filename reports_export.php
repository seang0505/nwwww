<?php
session_start();
// includes/db_connect.php is typically included here, but unnecessary if only displaying text.
// If you implement actual database logic, include('includes/db_connect.php');

// FIX: Security Check: This condition allows BOTH Admin and Staff (anyone logged in)
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

// Fetch dates from the URL for display
$start_date = isset($_GET['start']) ? $_GET['start'] : 'N/A';
$end_date = isset($_GET['end']) ? $_GET['end'] : 'N/A';

include('includes/header.php'); 
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">PDF Report Generation (Advanced Feature)</h1>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 bg-danger text-white">
        <h6 class="m-0 font-weight-bold">Feature Under Development</h6>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            This module is designed to use an external PHP library (like **FPDF** or **Dompdf**) to convert the sales data into a printable PDF document.
        </div>
        
        <p>The system received the request for the report covering:</p>
        <p><strong>Start Date:</strong> <?php echo htmlspecialchars($start_date); ?></p>
        <p><strong>End Date:</strong> <?php echo htmlspecialchars($end_date); ?></p>


        <a href="reports.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Sales Reports</a>
    </div>
</div>

<?php 
include('includes/footer.php'); 
?>