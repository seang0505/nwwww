<?php
// Start the session to track the user
session_start();

// Check if user is already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: dashboard.php");
    exit;
}

// Check for submission errors
$error = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : '';
unset($_SESSION['error_message']); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login - Ly Heng Computer Center</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        /* NEW: Symmetric Background Styling */
        body {
            background: #2c3e50; /* Fallback color */
            /* Radial gradient creates a symmetric light source behind the card */
            background: radial-gradient(circle, rgba(78,115,223,1) 0%, rgba(34,74,190,1) 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .container {
            width: 100%;
        }

        /* Styling for the Left Branding Side */
        .brand-side {
            background-color: #4e73df;
            background-image: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
            height: 100%;
            padding: 40px;
        }

        .brand-text {
            font-size: 2.2rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2px;
            line-height: 1.1;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .brand-icon {
            font-size: 4.5rem;
            margin-bottom: 25px;
            filter: drop-shadow(2px 4px 6px rgba(0,0,0,0.2));
        }

        /* Card styling for symmetry */
        .card {
            border-radius: 15px;
            overflow: hidden;
        }

        .form-control-user {
            border-radius: 10px !important;
        }

        .btn-user {
            border-radius: 10px !important;
            font-weight: 700;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">
                <div class="card o-hidden border-0 shadow-lg">
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block p-0">
                                <div class="brand-side">
                                    <div class="brand-icon">
                                        <i class="fas fa-desktop"></i>
                                    </div>
                                    <div class="brand-text">
                                        Ly Heng<br>Computer Center
                                    </div>
                                    <div class="mt-3" style="opacity: 0.7; letter-spacing: 1px;">
                                        Management System v1.0
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4 font-weight-bold">Welcome Back!</h1>
                                    </div>

                                    <?php if ($error): ?>
                                        <div class="alert alert-danger text-center small" role="alert"><?php echo $error; ?></div>
                                    <?php endif; ?>

                                    <form class="user" action="login_process.php" method="POST">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-user" name="username" placeholder="Username" required>
                                        </div>
                                        <div class="form-group">
                                            <input type="password" class="form-control form-control-user" name="password" placeholder="Password" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-user btn-block shadow-sm">
                                            Login to Dashboard
                                        </button>
                                        <hr>
                                    </form>
                                    <div class="text-center">
                                        <small class="text-muted">Professional IT Solutions</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
</body>
</html>