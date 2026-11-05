<?php
// Starts the session and provides login helpers
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

// Redirects to the login page if not logged in.
// Pass allowed roles, e.g. requireLogin(['admin']), to restrict a page.
function requireLogin(array $roles = []): void
{
    $base = defined('BASE_URL') ? BASE_URL : '/dental-clinic/public';

    if (!isLoggedIn()) {
        header('Location: ' . $base . '/login.php');
        exit;
    }
    if ($roles && !in_array($_SESSION['role'], $roles, true)) {
        http_response_code(403);
        exit('Access denied.');
    }
}