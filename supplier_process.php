<?php
// supplier_process.php
session_start();
include('includes/db_connect.php');

// Security Check
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dashboard.php");
    exit;
}

$action = $_POST['action'];

// Sanitize inputs
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name = $conn->real_escape_string($_POST['name']);
$contact = $conn->real_escape_string($_POST['contact']);
$phone = $conn->real_escape_string($_POST['phone']);
$address = $conn->real_escape_string($_POST['address']);

if ($action == 'add') {
    // --- 1. ADD NEW SUPPLIER ---
    if (!empty($name)) {
        
        // ++ CHECK 1: តើឈ្មោះក្រុមហ៊ុននេះមានរួចហើយឬនៅ? ++
        $check_name = $conn->query("SELECT id FROM suppliers WHERE name = '$name'");
        if ($check_name->num_rows > 0) {
            $_SESSION['error'] = "Error: The supplier name '$name' already exists.";
            header("Location: suppliers.php");
            exit;
        }

        // ++ CHECK 2: តើលេខទូរស័ព្ទនេះមានគេប្រើហើយឬនៅ? (បើគេមិនបានដាក់លេខ មិនបាច់ឆែកទេ) ++
        if (!empty($phone)) {
            $check_phone = $conn->query("SELECT id FROM suppliers WHERE phone = '$phone'");
            if ($check_phone->num_rows > 0) {
                $_SESSION['error'] = "Error: The phone number '$phone' is already registered to another supplier.";
                header("Location: suppliers.php");
                exit;
            }
        }

        // INSERT (បើមិនស្ទួនទេ ទើបអនុញ្ញាតឱ្យបញ្ចូល)
        $sql = "INSERT INTO suppliers (name, contact_person, phone, address) VALUES ('$name', '$contact', '$phone', '$address')";
        
        if ($conn->query($sql) === TRUE) {
            $_SESSION['message'] = "Supplier '$name' added successfully!";
        } else {
            $_SESSION['error'] = "Error adding supplier: " . $conn->error;
        }

    } else {
        $_SESSION['error'] = "Supplier Name is required!";
    }

} elseif ($action == 'edit' && $id > 0) {
    // --- 2. UPDATE EXISTING SUPPLIER ---
    if (!empty($name)) {
        
        // ++ CHECK DUPLICATE NAME (លើកលែងតែខ្លួនឯង) ++
        $check_name = $conn->query("SELECT id FROM suppliers WHERE name = '$name' AND id != $id");
        if ($check_name->num_rows > 0) {
            $_SESSION['error'] = "Error: The supplier name '$name' is already taken.";
            header("Location: suppliers.php");
            exit;
        }

        // ++ CHECK DUPLICATE PHONE (លើកលែងតែខ្លួនឯង) ++
        if (!empty($phone)) {
            $check_phone = $conn->query("SELECT id FROM suppliers WHERE phone = '$phone' AND id != $id");
            if ($check_phone->num_rows > 0) {
                $_SESSION['error'] = "Error: The phone number '$phone' is already used by another supplier.";
                header("Location: suppliers.php");
                exit;
            }
        }

        $sql = "UPDATE suppliers SET 
                name = '$name', 
                contact_person = '$contact', 
                phone = '$phone', 
                address = '$address' 
                WHERE id = $id";
        
        if ($conn->query($sql) === TRUE) {
            $_SESSION['message'] = "Supplier updated successfully!";
        } else {
            $_SESSION['error'] = "Error updating supplier: " . $conn->error;
        }
    } else {
        $_SESSION['error'] = "Supplier Name cannot be empty!";
    }
}

$conn->close();
header("Location: suppliers.php");
exit;
?>