<?php
// Helper functions for the Travel Wishlist CMS

// Sanitize input data
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Validate email format
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Generate secure password hash
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Verify password against hash
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Generate URL with base path
function url($path = '') {
    $base = defined('BASE_PATH') ? BASE_PATH : '';
    $path = ltrim($path, '/');
    return $base . ($path ? '/' . $path : '');
}

// Redirect to login if not authenticated
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . url('login.php'));
        exit();
    }
}

// Get current user ID
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

// Format date for display
function formatDate($date) {
    if (empty($date) || $date === '0000-00-00') {
        return 'Not set';
    }
    return date('M j, Y', strtotime($date));
}

// Generate unique filename for uploads
function generateUniqueFilename($originalName) {
    $extension = pathinfo($originalName, PATHINFO_EXTENSION);
    return uniqid() . '_' . time() . '.' . $extension;
}

// Validate uploaded file
function validateUploadedFile($file) {
    $errors = [];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'File upload error occurred.';
        return $errors;
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        $errors[] = 'File size exceeds maximum allowed size (5MB).';
    }
    
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ALLOWED_EXTENSIONS)) {
        $errors[] = 'Invalid file type. Only JPG, JPEG, PNG, and GIF files are allowed.';
    }
    
    return $errors;
}

// Get status badge HTML
function getStatusBadge($status) {
    $badges = [
        'planned' => '<span class="badge badge-primary">Planned</span>',
        'in_progress' => '<span class="badge badge-warning">In Progress</span>',
        'visited' => '<span class="badge badge-success">Visited</span>'
    ];
    
    return $badges[$status] ?? '<span class="badge badge-secondary">Unknown</span>';
}

// Escape output for HTML
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
?>

