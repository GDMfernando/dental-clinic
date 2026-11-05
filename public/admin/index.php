<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

// Only a logged-in admin can open this page
requireLogin(['admin']);

$pageTitle = 'Admin Dashboard';
$fullName  = $_SESSION['full_name'];

require VIEW_PATH . '/admin/dashboard.php';