<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

// Only a logged-in admin can open the users page
requireLogin(['admin']);

// SAMPLE DATA for the UI. This will be replaced with a query on the
// users table when user management is connected.
$users = [
    ['name' => 'Admin User',   'username' => 'admin',  'email' => 'admin@example.com', 'role' => 'admin'],
    ['name' => 'Nimal Perera', 'username' => 'nimal',  'email' => 'nimal@example.com', 'role' => 'staff'],
    ['name' => 'Kamala Silva', 'username' => 'kamala', 'email' => 'kamala@example.com', 'role' => 'staff'],
];

$pageTitle = 'Users';
$activeNav = 'users';
require VIEW_PATH . '/admin/users.php';