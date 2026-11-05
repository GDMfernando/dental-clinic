<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

// Staff and admin can open this page
requireLogin(['staff', 'admin']);

$pageTitle = 'Staff Dashboard';
$fullName  = $_SESSION['full_name'];

require VIEW_PATH . '/staff/dashboard.php';