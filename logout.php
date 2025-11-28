<?php
require_once 'config/database.php';

// Destroy session and redirect to login
session_destroy();
header('Location: login.php?message=logged_out');
exit();
?>
