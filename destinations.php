<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = getCurrentUserId();
$pdo = getDBConnection();

// Get filter parameters
$status_filter = $_GET['status'] ?? '';
$sort_by = $_GET['sort'] ?? 'created_at';
$sort_order = $_GET['order'] ?? 'DESC';

// Validate sort parameters
$allowed_sorts = ['name', 'country', 'target_date', 'status', 'priority', 'created_at'];
if (!in_array($sort_by, $allowed_sorts)) {
    $sort_by = 'created_at';
}

if (!in_array($sort_order, ['ASC', 'DESC'])) {
    $sort_order = 'DESC';
}

// Build query
$where_clause = "WHERE user_id = ?";
$params = [$user_id];

if (!empty($status_filter) && in_array($status_filter, ['planned', 'in_progress', 'visited'])) {
    $where_clause .= " AND status = ?";
    $params[] = $status_filter;
}

$sql = "SELECT * FROM destinations $where_clause ORDER BY $sort_by $sort_order";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$destinations = $stmt->fetchAll();

// Get status counts for filter tabs
$stmt = $pdo->prepare("SELECT status, COUNT(*) as count FROM destinations WHERE user_id = ? GROUP BY status");
$stmt->execute([$user_id]);
$status_counts = [];
foreach ($stmt->fetchAll() as $row) {
    $status_counts[$row['status']] = $row['count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Destinations - Travel Wishlist</title>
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
                <a href="destinations.php" class="nav-link active">My Destinations</a>
                <a href="add_destination.php" class="nav-link">Add Destination</a>
                <div class="nav-user">
                    <span>Welcome, <?php echo e($_SESSION['first_name']); ?>!</span>
                    <a href="logout.php" class="nav-link">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="destinations-page">
            <div class="page-header">
                <h1>My Destinations</h1>
                <a href="add_destination.php" class="btn btn-primary">Add New Destination</a>
            </div>

            <!-- Filter Tabs -->
            <div class="filter-tabs">
                <a href="?sort=<?php echo e($sort_by); ?>&order=<?php echo e($sort_order); ?>" 
                   class="tab <?php echo empty($status_filter) ? 'active' : ''; ?>">
                    All (<?php echo count($destinations); ?>)
                </a>
                <a href="?status=planned&sort=<?php echo e($sort_by); ?>&order=<?php echo e($sort_order); ?>" 
                   class="tab <?php echo $status_filter === 'planned' ? 'active' : ''; ?>">
                    Planned (<?php echo $status_counts['planned'] ?? 0; ?>)
                </a>
                <a href="?status=in_progress&sort=<?php echo e($sort_by); ?>&order=<?php echo e($sort_order); ?>" 
                   class="tab <?php echo $status_filter === 'in_progress' ? 'active' : ''; ?>">
                    In Progress (<?php echo $status_counts['in_progress'] ?? 0; ?>)
                </a>
                <a href="?status=visited&sort=<?php echo e($sort_by); ?>&order=<?php echo e($sort_order); ?>" 
                   class="tab <?php echo $status_filter === 'visited' ? 'active' : ''; ?>">
                    Visited (<?php echo $status_counts['visited'] ?? 0; ?>)
                </a>
            </div>

            <!-- Sort Options -->
            <div class="sort-options">
                <label>Sort by:</label>
                <select onchange="updateSort(this.value)">
                    <option value="created_at" <?php echo $sort_by === 'created_at' ? 'selected' : ''; ?>>Date Added</option>
                    <option value="name" <?php echo $sort_by === 'name' ? 'selected' : ''; ?>>Name</option>
                    <option value="country" <?php echo $sort_by === 'country' ? 'selected' : ''; ?>>Country</option>
                    <option value="target_date" <?php echo $sort_by === 'target_date' ? 'selected' : ''; ?>>Target Date</option>
                    <option value="priority" <?php echo $sort_by === 'priority' ? 'selected' : ''; ?>>Priority</option>
                </select>
                
                <select onchange="updateOrder(this.value)">
                    <option value="DESC" <?php echo $sort_order === 'DESC' ? 'selected' : ''; ?>>Descending</option>
                    <option value="ASC" <?php echo $sort_order === 'ASC' ? 'selected' : ''; ?>>Ascending</option>
                </select>
            </div>

            <!-- Destinations Grid -->
            <?php if (empty($destinations)): ?>
                <div class="empty-state">
                    <h3>No destinations found</h3>
                    <p>Start building your travel wishlist by adding your first destination!</p>
                    <a href="add_destination.php" class="btn btn-primary">Add Destination</a>
                </div>
            <?php else: ?>
                <div class="destinations-grid">
                    <?php foreach ($destinations as $destination): ?>
                        <div class="destination-card">
                            <?php if ($destination['image_filename']): ?>
                                <div class="destination-image">
                                    <img src="uploads/<?php echo e($destination['image_filename']); ?>" 
                                         alt="<?php echo e($destination['name']); ?>">
                                </div>
                            <?php endif; ?>
                            
                            <div class="destination-content">
                                <div class="destination-header">
                                    <h3><?php echo e($destination['name']); ?></h3>
                                    <div class="destination-meta">
                                        <?php echo getStatusBadge($destination['status']); ?>
                                        <span class="priority">Priority: <?php echo $destination['priority']; ?></span>
                                    </div>
                                </div>
                                
                                <p class="destination-country"><?php echo e($destination['country']); ?></p>
                                
                                <?php if (!empty($destination['description'])): ?>
                                    <p class="destination-description">
                                        <?php echo e(substr($destination['description'], 0, 100)); ?>
                                        <?php if (strlen($destination['description']) > 100): ?>...<?php endif; ?>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if ($destination['target_date']): ?>
                                    <p class="destination-date">
                                        <strong>Target:</strong> <?php echo formatDate($destination['target_date']); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <div class="destination-actions">
                                    <a href="view_destination.php?id=<?php echo $destination['id']; ?>" class="btn btn-sm">View</a>
                                    <a href="edit_destination.php?id=<?php echo $destination['id']; ?>" class="btn btn-sm btn-outline">Edit</a>
                                    <a href="delete_destination.php?id=<?php echo $destination['id']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this destination?')">Delete</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function updateSort(sortBy) {
            const urlParams = new URLSearchParams(window.location.search);
            urlParams.set('sort', sortBy);
            window.location.search = urlParams.toString();
        }
        
        function updateOrder(order) {
            const urlParams = new URLSearchParams(window.location.search);
            urlParams.set('order', order);
            window.location.search = urlParams.toString();
        }
    </script>
    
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

