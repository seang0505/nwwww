<?php
// user_edit.php
session_start();
include('includes/db_connect.php');

// Security Check: Only Admin can edit users
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit;
}

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch current user data
// ចំណាំ: យើងប្រើ 'phone' ជំនួស 'phone_number' ព្រោះយើងបានកែ Database រួចហើយ
$res = $conn->query("SELECT * FROM users WHERE id = $user_id");

if (!$res || $res->num_rows == 0) {
    $_SESSION['error'] = "User not found.";
    header("Location: users.php");
    exit;
}
$user = $res->fetch_assoc();

include('includes/header.php'); 
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit User: <?php echo htmlspecialchars($user['username']); ?></h1>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    <?php endif; ?>

    <div class="card shadow mb-4 col-md-8">
        <div class="card-body">
            <form action="user_process.php" method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="<?php echo $user['id']; ?>">

                <div class="form-group">
                    <label class="font-weight-bold">Username</label>
                    <input type="text" name="username" class="form-control" 
                           value="<?php echo htmlspecialchars($user['username']); ?>" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Email Address</label>
                    <input type="email" name="email" class="form-control" 
                           value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Phone Number</label>
                    <input type="text" name="phone" class="form-control" 
                           value="<?php echo htmlspecialchars($user['phone']); ?>">
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-danger">New Password</label>
                    <div class="input-group">
                        <input type="password" id="passInput" name="password" class="form-control" 
                               placeholder="Type new password here to change it">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePass()">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>
                    <small class="text-muted">Leave it blank to keep old password</small>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Role</label>
                    <input type="text" class="form-control bg-light" 
                           value="<?php echo ucfirst($user['role']); ?> (Cannot Change)" disabled>
                    <small class="text-muted"><i class="fas fa-lock"></i> User roles cannot be edited.</small>
                </div>

                <hr>
                <button type="submit" class="btn btn-primary shadow-sm">
                    <i class="fas fa-save fa-sm"></i> Update User
                </button>
                <a href="users.php" class="btn btn-secondary shadow-sm">Cancel</a>
            </form>
        </div>
    </div>
</div>

<script>
function togglePass() {
    var x = document.getElementById("passInput");
    var icon = document.getElementById("eyeIcon");
    if (x.type === "password") {
        x.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        x.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>

<?php include('includes/footer.php'); ?>