<?php
session_start();
if (isset($_SESSION['admin_logged_in'])) {
    header('Location: admin.php');
    exit;
}

// Default credentials
$default_username = 'admin';
$default_password = 'pnhs@2024';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Simple authentication
    if ($username === $default_username && $password === $default_password) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        $_SESSION['login_time'] = time();
        header('Location: admin.php');
        exit;
    } else {
        $error = "Invalid credentials!";
    }
}

// Check if it's first time setup
$config_file = 'admin-config.json';
$first_time = !file_exists($config_file);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - PNHS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #4169e1 0%, #ff69b4 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .first-time-alert {
            background: linear-gradient(135deg, #ffd700, #ffed4e);
            border: none;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="login-card p-4">
                    <div class="text-center mb-4">
                        <img src="images/school-logo.png" alt="School Logo" class="img-fluid mb-3" style="max-height: 80px;">
                        <h3>PNHS Admin Login</h3>
                        <p class="text-muted">Padapada National High School</p>
                    </div>
                    
                    <?php if ($first_time): ?>
                    <div class="alert first-time-alert mb-3">
                        <strong>First Time Setup!</strong><br>
                        Please use the default credentials below and change your password after login.
                    </div>
                    <?php endif; ?>
                    
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="<?php echo $first_time ? 'admin' : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                            <?php if ($first_time): ?>
                            <small class="text-muted">Default password: pnhs@2024</small>
                            <?php endif; ?>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary w-100 py-2">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>
                    </form>
                    
                    <?php if ($first_time): ?>
                    <div class="alert alert-info mt-3">
                        <small>
                            <strong>Security Notice:</strong> This is your first login. Please change the default password immediately after logging in.
                        </small>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>