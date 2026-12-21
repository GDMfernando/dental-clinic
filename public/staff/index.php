<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/dashboard.php';

// Staff and admin can open this page
requireLogin(['staff', 'admin']);

$pageTitle = 'Staff Dashboard';
$fullName  = $_SESSION['full_name'];
extract(getDashboardData($pdo));

require VIEW_PATH . '/staff/dashboard.php';