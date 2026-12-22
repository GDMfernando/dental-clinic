<?php
// Starts the session and provides login helpers
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

// Ends the session after 30 minutes without activity
function checkSessionTimeout(): void
{
    if (isset($_SESSION['last_activity']) && time() - $_SESSION['last_activity'] > 30 * 60) {
        session_unset();
        session_destroy();
        session_start();
    }
    $_SESSION['last_activity'] = time();
}

// Redirects to the login page if not logged in.
// Pass allowed roles
function requireLogin(array $roles = []): void
{
    checkSessionTimeout();
    $base = defined('BASE_URL') ? BASE_URL : '/dental-clinic/public';

    if (!isLoggedIn()) {
        header('Location: ' . $base . '/login.php');
        exit;
    }

    $current = basename($_SERVER['SCRIPT_NAME']);
    if (!empty($_SESSION['must_change']) && $current !== 'change_password.php') {
        header('Location: ' . $base . '/change_password.php');
        exit;
    }
    if ($roles && !in_array($_SESSION['role'], $roles, true)) {
        http_response_code(403);
        exit('Access denied.');
    }
}
