<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$destination_id = (int)($_GET['id'] ?? 0);
$user_id = getCurrentUserId();

if (!$destination_id) {
    header('Location: destinations.php');
    exit();
}

$pdo = getDBConnection();

// Get destination details to check ownership and get image filename
$stmt = $pdo->prepare("SELECT * FROM destinations WHERE id = ? AND user_id = ?");
$stmt->execute([$destination_id, $user_id]);
$destination = $stmt->fetch();

if (!$destination) {
    header('Location: destinations.php');
    exit();
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    try {
        // Start transaction
        $pdo->beginTransaction();
        
        // Delete related travel goals first
        $stmt = $pdo->prepare("DELETE FROM travel_goals WHERE destination_id = ? AND user_id = ?");
        $stmt->execute([$destination_id, $user_id]);
        
        // Delete the destination
        $stmt = $pdo->prepare("DELETE FROM destinations WHERE id = ? AND user_id = ?");
        $stmt->execute([$destination_id, $user_id]);
        
        // Delete associated image file if it exists
        if ($destination['image_filename'] && file_exists(UPLOAD_DIR . $destination['image_filename'])) {
            unlink(UPLOAD_DIR . $destination['image_filename']);
        }
        
        // Commit transaction
        $pdo->commit();
        
        $success = true;
    } catch (PDOException $e) {
        // Rollback transaction on error
        $pdo->rollback();
        $error = 'Failed to delete destination. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete <?php echo e($destination['name']); ?> - Travel Wishlist</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <h2>Travel Wishlist</h2>
            </div>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="destinations.php" class="nav-link">My Destinations</a>
                <a href="add_destination.php" class="nav-link">Add Destination</a>
                <div class="nav-user">
                    <span>Welcome, <?php echo e($_SESSION['first_name']); ?>!</span>
                    <a href="logout.php" class="nav-link">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="delete-confirmation">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <h2>Destination Deleted</h2>
                    <p>The destination "<?php echo e($destination['name']); ?>" has been successfully deleted.</p>
                    <a href="destinations.php" class="btn btn-primary">Back to Destinations</a>
                </div>
            <?php else: ?>
                <h1>Delete Destination</h1>
                
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <?php echo e($error); ?>
                    </div>
                <?php endif; ?>
                
                <div class="delete-warning">
                    <h2>Are you sure you want to delete this destination?</h2>
                    
                    <div class="destination-preview">
                        <?php if ($destination['image_filename']): ?>
                            <img src="uploads/<?php echo e($destination['image_filename']); ?>" 
                                 alt="<?php echo e($destination['name']); ?>" 
                                 style="max-width: 200px; height: auto;">
                        <?php endif; ?>
                        
                        <div class="destination-info">
                            <h3><?php echo e($destination['name']); ?></h3>
                            <p><strong>Country:</strong> <?php echo e($destination['country']); ?></p>
                            <p><strong>Status:</strong> <?php echo getStatusBadge($destination['status']); ?></p>
                            <?php if ($destination['target_date']): ?>
                                <p><strong>Target Date:</strong> <?php echo formatDate($destination['target_date']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="warning-message">
                        <p><strong>Warning:</strong> This action cannot be undone. Deleting this destination will also remove:</p>
                        <ul>
                            <li>All associated travel goals</li>
                            <li>The uploaded image (if any)</li>
                            <li>All notes and descriptions</li>
                        </ul>
                    </div>
                    
                    <form method="POST" action="">
                        <div class="form-actions">
                            <button type="submit" name="confirm_delete" class="btn btn-danger">Yes, Delete Destination</button>
                            <a href="view_destination.php?id=<?php echo $destination_id; ?>" class="btn btn-outline">Cancel</a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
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

