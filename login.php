<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validation
    if (empty($username)) {
        $errors[] = 'Username or email is required.';
    }
    
    if (empty($password)) {
        $errors[] = 'Password is required.';
    }
    
    // Authenticate user
    if (empty($errors)) {
        try {
            $pdo = getDBConnection();
            
            // Check if input is email or username
            $field = validateEmail($username) ? 'email' : 'username';
            
            $stmt = $pdo->prepare("SELECT id, username, password_hash, first_name, last_name FROM users WHERE $field = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            if ($user && verifyPassword($password, $user['password_hash'])) {
                // Login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['last_name'] = $user['last_name'];
                
                header('Location: dashboard.php');
                exit();
            } else {
                $errors[] = 'Invalid username/email or password.';
            }
        } catch (PDOException $e) {
            $errors[] = 'Database error occurred.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Travel Wishlist</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo">
                    <i class="fas fa-globe-americas"></i>
                    <h1>Travel Wishlist</h1>
                </div>
                <p class="tagline">Your journey begins here</p>
            </div>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-triangle"></i>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="login-form">
                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" id="username" name="username" 
                               value="<?php echo e($_POST['username'] ?? ''); ?>" 
                               placeholder="Username or Email" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" id="password" name="password" 
                               placeholder="Password" required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt"></i>
                    Sign In
                </button>
            </form>
            
            <div class="login-footer">
                <p class="auth-link">
                    Don't have an account? <a href="register.php">Create one here</a>
                </p>
            </div>
        </div>
        
        <div class="login-illustration">
            <div class="illustration-content">
                <h2>Plan Your Adventures</h2>
                <p>Create your personal travel wishlist, track destinations, and make your travel dreams come true.</p>
                <div class="feature-list">
                    <div class="feature-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Track destinations</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Plan trips</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-images"></i>
                        <span>Save memories</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Copyright Footer -->
    <div class="copyright-footer">
        <div class="copyright-content">
            <span>© 2025</span>
            <span class="separator">•</span>
            <span>Developed by </span>
            <a href="https://rivertheme.com" class="fw-bold text-decoration-none" target="_blank" rel="noopener">RiverTheme</a>
        </div>
    </div>
</body>
</html>

