<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name'] ?? '');
    $country = sanitizeInput($_POST['country'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $notes = sanitizeInput($_POST['notes'] ?? '');
    $target_date = $_POST['target_date'] ?? '';
    $status = $_POST['status'] ?? 'planned';
    $priority = (int)($_POST['priority'] ?? 1);
    
    // Validation
    if (empty($name)) {
        $errors[] = 'Destination name is required.';
    }
    
    if (empty($country)) {
        $errors[] = 'Country is required.';
    }
    
    if (!in_array($status, ['planned', 'in_progress', 'visited'])) {
        $status = 'planned';
    }
    
    if ($priority < 1 || $priority > 5) {
        $priority = 1;
    }
    
    // Handle image upload
    $image_filename = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload_errors = validateUploadedFile($_FILES['image']);
        
        if (empty($upload_errors)) {
            $image_filename = generateUniqueFilename($_FILES['image']['name']);
            $upload_path = UPLOAD_DIR . $image_filename;
            
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $errors[] = 'Failed to upload image.';
                $image_filename = null;
            }
        } else {
            $errors = array_merge($errors, $upload_errors);
        }
    }
    
    // Save destination if no errors
    if (empty($errors)) {
        try {
            $pdo = getDBConnection();
            
            $stmt = $pdo->prepare("INSERT INTO destinations (user_id, name, country, description, notes, target_date, status, image_filename, priority) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                getCurrentUserId(),
                $name,
                $country,
                $description,
                $notes,
                $target_date ?: null,
                $status,
                $image_filename,
                $priority
            ]);
            
            $success = true;
        } catch (PDOException $e) {
            $errors[] = 'Failed to save destination. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Destination - Travel Wishlist</title>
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
                <a href="add_destination.php" class="nav-link active">Add Destination</a>
                <div class="nav-user">
                    <span>Welcome, <?php echo e($_SESSION['first_name']); ?>!</span>
                    <a href="logout.php" class="nav-link">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="form-container">
            <h1>Add New Destination</h1>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    Destination added successfully! <a href="destinations.php">View all destinations</a>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <?php if (!$success): ?>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Destination Name *</label>
                        <input type="text" id="name" name="name" value="<?php echo e($_POST['name'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="country">Country *</label>
                        <input type="text" id="country" name="country" value="<?php echo e($_POST['country'] ?? ''); ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3"><?php echo e($_POST['description'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" rows="3" placeholder="Personal notes, tips, things to remember..."><?php echo e($_POST['notes'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="target_date">Target Travel Date</label>
                        <input type="date" id="target_date" name="target_date" value="<?php echo e($_POST['target_date'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="planned" <?php echo ($_POST['status'] ?? 'planned') === 'planned' ? 'selected' : ''; ?>>Planned</option>
                            <option value="in_progress" <?php echo ($_POST['status'] ?? '') === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                            <option value="visited" <?php echo ($_POST['status'] ?? '') === 'visited' ? 'selected' : ''; ?>>Visited</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="priority">Priority</label>
                        <select id="priority" name="priority">
                            <option value="1" <?php echo ($_POST['priority'] ?? '1') === '1' ? 'selected' : ''; ?>>1 - Low</option>
                            <option value="2" <?php echo ($_POST['priority'] ?? '') === '2' ? 'selected' : ''; ?>>2</option>
                            <option value="3" <?php echo ($_POST['priority'] ?? '') === '3' ? 'selected' : ''; ?>>3 - Medium</option>
                            <option value="4" <?php echo ($_POST['priority'] ?? '') === '4' ? 'selected' : ''; ?>>4</option>
                            <option value="5" <?php echo ($_POST['priority'] ?? '') === '5' ? 'selected' : ''; ?>>5 - High</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="image">Image (Optional)</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <small>Maximum file size: 5MB. Supported formats: JPG, JPEG, PNG, GIF</small>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Add Destination</button>
                    <a href="destinations.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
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

