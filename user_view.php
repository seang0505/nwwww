<?php
session_start();
include('includes/db_connect.php');

// Security Check: ONLY Admin should access this page
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit;
}

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch user data
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    $_SESSION['error'] = "User not found.";
    header("Location: users.php");
    exit;
}

$user = $result->fetch_assoc();
include('includes/header.php'); 
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">User Profile: <?php echo htmlspecialchars($user['username']); ?></h1>
        <a href="users.php" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Users
        </a>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">Account Details</h6>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th class="bg-light" width="35%">User ID:</th>
                            <td><?php echo $user['id']; ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Username:</th>
                            <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Email:</th>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Phone:</th>
                            <td><?php echo htmlspecialchars($user['phone']); ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Account Role:</th>
                            <td>
                                <span class="badge <?php echo ($user['role'] == 'admin') ? 'badge-danger' : 'badge-info'; ?>">
                                    <?php echo ucfirst($user['role']); ?>
                                </span>
                            </td>
                        </tr>
                        <tr class="table-warning">
                            <th class="font-weight-bold">Login Password:</th>
                            <td class="text-danger font-weight-bold" style="font-family: 'Courier New', Courier, monospace;">
                                <?php 
                                // Note: If the password is hashed, it will show the hash string.
                                echo htmlspecialchars($user['password']); 
                                ?>
                            </td>
                        </tr>
                    </table>
                    
                    <div class="mt-4">
                        <a href="user_edit.php?id=<?php echo $user['id']; ?>" class="btn btn-info btn-block shadow-sm">
                            <i class="fas fa-edit fa-sm text-white-50"></i> Edit This User
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>