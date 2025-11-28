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

// Get destination details
$stmt = $pdo->prepare("SELECT * FROM destinations WHERE id = ? AND user_id = ?");
$stmt->execute([$destination_id, $user_id]);
$destination = $stmt->fetch();

if (!$destination) {
    header('Location: destinations.php');
    exit();
}

// Get travel goals for this destination
$stmt = $pdo->prepare("SELECT * FROM travel_goals WHERE destination_id = ? AND user_id = ? ORDER BY created_at ASC");
$stmt->execute([$destination_id, $user_id]);
$goals = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($destination['name']); ?> - Travel Wishlist</title>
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
        <div class="destination-detail">
            <div class="detail-header">
                <div class="detail-title">
                    <h1><?php echo e($destination['name']); ?></h1>
                    <p class="destination-country"><?php echo e($destination['country']); ?></p>
                </div>
                <div class="detail-actions">
                    <a href="edit_destination.php?id=<?php echo $destination['id']; ?>" class="btn btn-primary">Edit</a>
                    <a href="destinations.php" class="btn btn-outline">Back to List</a>
                </div>
            </div>

            <div class="detail-content">
                <?php if ($destination['image_filename']): ?>
                    <div class="detail-image">
                        <img src="uploads/<?php echo e($destination['image_filename']); ?>" 
                             alt="<?php echo e($destination['name']); ?>">
                    </div>
                <?php endif; ?>

                <div class="detail-info">
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Status:</label>
                            <div><?php echo getStatusBadge($destination['status']); ?></div>
                        </div>
                        
                        <div class="info-item">
                            <label>Priority:</label>
                            <div class="priority-display">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <span class="star <?php echo $i <= $destination['priority'] ? 'filled' : ''; ?>">★</span>
                                <?php endfor; ?>
                                (<?php echo $destination['priority']; ?>/5)
                            </div>
                        </div>
                        
                        <?php if ($destination['target_date']): ?>
                            <div class="info-item">
                                <label>Target Date:</label>
                                <div><?php echo formatDate($destination['target_date']); ?></div>
                            </div>
                        <?php endif; ?>
                        
                        <div class="info-item">
                            <label>Added:</label>
                            <div><?php echo formatDate($destination['created_at']); ?></div>
                        </div>
                        
                        <?php if ($destination['updated_at'] !== $destination['created_at']): ?>
                            <div class="info-item">
                                <label>Last Updated:</label>
                                <div><?php echo formatDate($destination['updated_at']); ?></div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($destination['description'])): ?>
                        <div class="detail-section">
                            <h3>Description</h3>
                            <p><?php echo nl2br(e($destination['description'])); ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($destination['notes'])): ?>
                        <div class="detail-section">
                            <h3>Notes</h3>
                            <p><?php echo nl2br(e($destination['notes'])); ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($goals)): ?>
                        <div class="detail-section">
                            <h3>Travel Goals</h3>
                            <div class="goals-list">
                                <?php foreach ($goals as $goal): ?>
                                    <div class="goal-item <?php echo $goal['is_completed'] ? 'completed' : ''; ?>">
                                        <div class="goal-header">
                                            <span class="goal-type"><?php echo ucfirst(str_replace('_', ' ', $goal['goal_type'])); ?></span>
                                            <?php if ($goal['is_completed']): ?>
                                                <span class="goal-status completed">✓ Completed</span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="goal-description"><?php echo e($goal['goal_description']); ?></p>
                                        <?php if (!empty($goal['target_value'])): ?>
                                            <p class="goal-target"><strong>Target:</strong> <?php echo e($goal['target_value']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="detail-actions-bottom">
                        <a href="edit_destination.php?id=<?php echo $destination['id']; ?>" class="btn btn-primary">Edit Destination</a>
                        <a href="delete_destination.php?id=<?php echo $destination['id']; ?>" 
                           class="btn btn-danger" 
                           onclick="return confirm('Are you sure you want to delete this destination?')">Delete</a>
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

