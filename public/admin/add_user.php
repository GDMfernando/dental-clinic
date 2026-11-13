<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

requireLogin(['admin']);

$errors  = [];
$success = false;
$old     = ['full_name' => '', 'username' => '', 'email' => '', 'role' => 'staff'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['full_name'] = trim($_POST['full_name'] ?? '');
    $old['username']  = trim($_POST['username'] ?? '');
    $old['email']     = trim($_POST['email'] ?? '');
    $old['role']      = $_POST['role'] ?? 'staff';
    $password         = $_POST['password'] ?? '';
    $confirm          = $_POST['confirm_password'] ?? '';

    // Server-side validation
    if (!preg_match('/^[A-Za-z ]{2,100}$/', $old['full_name'])) {
        $errors[] = 'Full name must be 2 to 100 letters.';
    }

    if (strlen($old['username']) < 3 || strlen($old['username']) > 50) {
        $errors[] = 'Username must be 3 to 50 characters.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if (strlen($password) < 8 || strlen($password) > 100) {
        $errors[] = 'Password must be 8 to 100 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }
    if (!in_array($old['role'], ['admin', 'staff'], true)) {
        $errors[] = 'Choose a valid role.';
    }

    if (!$errors) {
        // Hash password stored in the database
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO users (full_name, username, password_hash, email, role)
                 VALUES (?, ?, ?, ?, ?)'
            );
             $stmt->execute([
                $old['full_name'], $old['username'], $hash, $old['email'], $old['role']
            ]);

            $success = true;
            $old = ['full_name' => '', 'username' => '', 'email' => '', 'role' => 'staff'];
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = 'That username or email is already in use.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'Could not save the user. Please try again.';
            }
        }
    }
}
require VIEW_PATH . '/admin/add_user.php';