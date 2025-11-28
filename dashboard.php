<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = getCurrentUserId();
$pdo = getDBConnection();

// Get user statistics
$stats = [];

// Total destinations
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM destinations WHERE user_id = ?");
$stmt->execute([$user_id]);
$stats['total'] = $stmt->fetchColumn();

// Destinations by status
$stmt = $pdo->prepare("SELECT status, COUNT(*) as count FROM destinations WHERE user_id = ? GROUP BY status");
$stmt->execute([$user_id]);
$status_counts = $stmt->fetchAll();

$stats['planned'] = 0;
$stats['in_progress'] = 0;
$stats['visited'] = 0;

foreach ($status_counts as $status) {
    $stats[$status['status']] = $status['count'];
}

// Recent destinations
$stmt = $pdo->prepare("SELECT * FROM destinations WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$user_id]);
$recent_destinations = $stmt->fetchAll();

// Upcoming destinations (with target dates)
$stmt = $pdo->prepare("SELECT * FROM destinations WHERE user_id = ? AND target_date >= CURDATE() AND status != 'visited' ORDER BY target_date ASC LIMIT 5");
$stmt->execute([$user_id]);
$upcoming_destinations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Travel Wishlist</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <h2>Travel Wishlist</h2>
            </div>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link active">Dashboard</a>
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
        <div class="dashboard">
            <h1>Dashboard</h1>
            
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3><?php echo $stats['total']; ?></h3>
                    <p>Total Destinations</p>
                </div>
                <div class="stat-card planned">
                    <h3><?php echo $stats['planned']; ?></h3>
                    <p>Planned</p>
                </div>
                <div class="stat-card in-progress">
                    <h3><?php echo $stats['in_progress']; ?></h3>
                    <p>In Progress</p>
                </div>
                <div class="stat-card visited">
                    <h3><?php echo $stats['visited']; ?></h3>
                    <p>Visited</p>
                </div>
            </div>

            <div class="dashboard-grid">
                <!-- Recent Destinations -->
                <div class="dashboard-section">
                    <h2>Recent Destinations</h2>
                    <?php if (empty($recent_destinations)): ?>
                        <p class="empty-state">No destinations added yet. <a href="add_destination.php">Add your first destination!</a></p>
                    <?php else: ?>
                        <div class="destination-list">
                            <?php foreach ($recent_destinations as $destination): ?>
                                <div class="destination-item">
                                    <div class="destination-info">
                                        <h4><?php echo e($destination['name']); ?></h4>
                                        <p><?php echo e($destination['country']); ?></p>
                                        <?php echo getStatusBadge($destination['status']); ?>
                                    </div>
                                    <div class="destination-actions">
                                        <a href="view_destination.php?id=<?php echo $destination['id']; ?>" class="btn btn-sm">View</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <a href="destinations.php" class="btn btn-outline">View All Destinations</a>
                    <?php endif; ?>
                </div>

                <!-- Upcoming Destinations -->
                <div class="dashboard-section">
                    <h2>Upcoming Trips</h2>
                    <?php if (empty($upcoming_destinations)): ?>
                        <p class="empty-state">No upcoming trips scheduled.</p>
                    <?php else: ?>
                        <div class="destination-list">
                            <?php foreach ($upcoming_destinations as $destination): ?>
                                <div class="destination-item">
                                    <div class="destination-info">
                                        <h4><?php echo e($destination['name']); ?></h4>
                                        <p><?php echo e($destination['country']); ?></p>
                                        <small>Target: <?php echo formatDate($destination['target_date']); ?></small>
                                        <?php echo getStatusBadge($destination['status']); ?>
                                    </div>
                                    <div class="destination-actions">
                                        <a href="view_destination.php?id=<?php echo $destination['id']; ?>" class="btn btn-sm">View</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <h2>Quick Actions</h2>
                <div class="action-buttons">
                    <a href="add_destination.php" class="btn btn-primary">Add New Destination</a>
                    <a href="destinations.php" class="btn btn-outline">Manage Destinations</a>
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

