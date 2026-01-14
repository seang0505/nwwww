<?php
// user_add.php
session_start();
include('includes/db_connect.php');
include('includes/header.php');

// Security Check: Only Admin can add users
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // បើមិនមែន Admin ទេ មិនឱ្យចូលទំព័រនេះទេ
    echo "<script>window.location.href='dashboard.php';</script>";
    exit;
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Add New User (Staff Signup)</h1>
</div>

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

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="user_process.php" method="POST">
            <input type="hidden" name="action" value="add">
            
            <input type="hidden" name="role" value="staff">

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold">Username</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="username" placeholder="Enter username" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold">Email Address</label>
                <div class="col-sm-9">
                    <input type="email" class="form-control" name="email" placeholder="example@mail.com" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold">Phone Number</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="phone" placeholder="012 345 678" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold">Password</label>
                <div class="col-sm-9">
                    <input type="password" class="form-control" name="password" placeholder="Create a secure password" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold">User Role</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control bg-light" value="Staff (Sales)" disabled>
                    <small class="text-muted">New users are automatically assigned as Staff. Only one Admin is allowed.</small>
                </div>
            </div>

            <hr>
            <div class="form-group row">
                <div class="col-sm-9 offset-sm-3">
                    <button type="submit" class="btn btn-success shadow-sm">
                        <i class="fas fa-check-circle fa-sm"></i> Create User
                    </button>
                    <a href="users.php" class="btn btn-secondary shadow-sm">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include('includes/footer.php'); ?>