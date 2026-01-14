<?php
// users.php
session_start();
include('includes/db_connect.php');

// Security Check
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

// Check Role (Only Admin can see this page)
if ($_SESSION['role'] !== 'admin') {
    echo "Access Denied";
    exit;
}

include('includes/header.php');
?>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">User Management</h1>
        <a href="user_add.php" class="d-none d-sm-inline-block btn btn-sm btn-success shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Add New User (Staff)
        </a>
    </div>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">System Users</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Phone</th> <th>Role</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // កែសម្រួល SQL: ប្តូរពី phone_number មក phone
                        $sql = "SELECT id, username, email, phone, role FROM users ORDER BY id ASC";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $row['id'] . "</td>";
                                echo "<td class='font-weight-bold'>" . htmlspecialchars($row['username']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                
                                // កែសម្រួលត្រង់នេះ: ហៅ $row['phone'] មកប្រើ
                                echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                                
                                echo "<td>" . ucfirst($row['role']) . "</td>";
                                echo "<td class='text-center'>";
                                echo "<a href='user_view.php?id=" . $row['id'] . "' class='btn btn-primary btn-circle btn-sm mr-1'><i class='fas fa-eye'></i></a>";
                                echo "<a href='user_edit.php?id=" . $row['id'] . "' class='btn btn-info btn-circle btn-sm mr-1'><i class='fas fa-edit'></i></a>";
                                
                                // Prevent deleting yourself (Admin)
                                if ($row['username'] !== $_SESSION['username']) {
                                    echo "<a href='user_delete.php?id=" . $row['id'] . "' class='btn btn-danger btn-circle btn-sm' onclick=\"return confirm('Are you sure you want to delete this user?');\"><i class='fas fa-trash'></i></a>";
                                }
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center'>No users found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php include('includes/footer.php'); ?>