<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['admin_logged_in'])) {
    header('Location: admin.php');
    exit;
}

// Simple encryption/decryption function
function encrypt($data, $key) {
    $iv = openssl_random_pseudo_bytes(16);
    $encrypted = openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv);
    return base64_encode($encrypted . '::' . $iv);
}

function decrypt($data, $key) {
    list($encrypted_data, $iv) = explode('::', base64_decode($data), 2);
    return openssl_decrypt($encrypted_data, 'AES-256-CBC', $key, 0, $iv);
}

// Configuration
$config_file = 'admin-config.json';
$encryption_key = 'PNHS_2024_SECURE_KEY_!@#$'; // Change this to a strong key

// Initialize default admin credentials if config doesn't exist
if (!file_exists($config_file)) {
    $default_username = 'admin';
    $default_password = 'pnhs@2024'; // Strong default password
    
    $config = [
        'username' => encrypt($default_username, $encryption_key),
        'password' => encrypt($default_password, $encryption_key),
        'created_at' => time(),
        'last_login' => null
    ];
    
    file_put_contents($config_file, json_encode($config, JSON_PRETTY_PRINT));
}

// Handle login
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (file_exists($config_file)) {
        $config = json_decode(file_get_contents($config_file), true);
        
        $stored_username = decrypt($config['username'], $encryption_key);
        $stored_password = decrypt($config['password'], $encryption_key);
        
        if ($username === $stored_username && $password === $stored_password) {
            // Successful login
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $username;
            $_SESSION['login_time'] = time();
            
            // Update last login
            $config['last_login'] = time();
            file_put_contents($config_file, json_encode($config, JSON_PRETTY_PRINT));
            
            header('Location: admin.php');
            exit;
        } else {
            $error = "Invalid username or password!";
        }
    } else {
        $error = "Configuration file missing. Please contact administrator.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - PNHS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #4169e1 0%, #ff69b4 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #4169e1 0%, #ff69b4 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .login-body {
            padding: 40px;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 2px solid #e1e5eb;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #4169e1;
            box-shadow: 0 0 0 0.2rem rgba(65, 105, 225, 0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, #4169e1 0%, #ff69b4 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .school-logo {
            max-height: 80px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="login-card">
                    <div class="login-header">
                        <img src="images/school-logo.png" alt="School Logo" class="school-logo" onerror="this.style.display='none'">
                        <h3><i class="fas fa-lock me-2"></i>PNHS Admin Portal</h3>
                        <p class="mb-0">Padapada National High School</p>
                    </div>
                    
                    <div class="login-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show">
                                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (!file_exists($config_file)): ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>First Time Setup:</strong> Using default credentials
                            </div>
                        <?php endif; ?>

                        <form method="POST" id="loginForm">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" name="username" class="form-control" placeholder="Enter username" required 
                                           value="<?php echo !file_exists($config_file) ? 'admin' : ''; ?>">
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-key"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                                </div>
                                <?php if (!file_exists($config_file)): ?>
                                    <small class="text-muted">Default password: pnhs@2024</small>
                                <?php endif; ?>
                            </div>
                            
                            <button type="submit" name="login" class="btn btn-login text-white w-100 mb-3">
                                <i class="fas fa-sign-in-alt me-2"></i>Login to Admin Panel
                            </button>
                        </form>

                        <?php if (!file_exists($config_file)): ?>
                            <div class="alert alert-warning">
                                <small>
                                    <i class="fas fa-shield-alt me-2"></i>
                                    <strong>Security Notice:</strong> Please change the default password after first login.
                                </small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>
</html>