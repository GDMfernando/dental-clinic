<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

// Already logged in: go straight to the right page
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/' . ($_SESSION['role'] === 'admin' ? 'admin' : 'staff') . '/index.php');
    exit;
}

$loginFailed = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username !== '' && $password !== '') {
        $stmt = $pdo->prepare(
            'SELECT user_id, full_name, password_hash, role, must_change_password
 FROM users WHERE username = ?'
        );
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            // New session ID after login, to prevent session fixation
            session_regenerate_id(true);

            $_SESSION['user_id']   = $user['user_id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role']      = $user['role'];
            $_SESSION['must_change'] = (bool) $user['must_change_password'];

            if (isset($_POST['api'])) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'message' => 'Login successful',
                    'role'    => $user['role']
                ]);
                exit;
            }
            header('Location: ' . BASE_URL . '/' . ($user['role'] === 'admin' ? 'admin' : 'staff') . '/index.php');
            exit;
        }
    }

    if (isset($_POST['api'])) {
        header('Content-Type: application/json');
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid username or password'
        ]);
        exit;
    }
    // Same message for every failure, so it does not reveal which part was wrong
    $loginFailed = true;
}

require VIEW_PATH . '/auth/login.php';
