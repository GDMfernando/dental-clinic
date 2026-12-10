<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

requireLogin(['admin']);

// Initialize variables
$errors = [];
$editId = 0;
$old = ['full_name' => '', 'username' => '', 'email' => '', 'role' => 'staff'];

// Messages and form data saved by the last redirect (shown once)
$successMessage = $_SESSION['users_flash'] ?? '';
$success        = $successMessage !== '';
$deleteError    = $_SESSION['users_error'] ?? '';

if (!empty($_SESSION['users_form'])) {   // failed Add/Edit
    $errors = $_SESSION['users_form']['errors'];
    $old    = $_SESSION['users_form']['old'];
    $editId = $_SESSION['users_form']['editId'];
}
unset($_SESSION['users_flash'], $_SESSION['users_error'], $_SESSION['users_form']);

// Handle Delete user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['do'] ?? '') === 'delete') {

    $deleteId = (int) ($_POST['user_id'] ?? 0);

    try {
        // Only staff accounts can be deleted; admins are protected on the server too
        $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ? AND role = 'staff'");
        $stmt->execute([$deleteId]);

        if ($stmt->rowCount() > 0) {
            $_SESSION['users_flash'] = 'User deleted successfully.';
        } else {
            $_SESSION['users_error'] = 'User not found, or admin accounts cannot be deleted.';
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $_SESSION['users_error'] = 'This user cannot be deleted because other records use it.';
    }

    header('Location: users.php');
    exit;
}

// Handle Add User and Edit User form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $userId = (int) ($_POST['user_id'] ?? 0);
    $isEdit = $userId > 0;

    $old['full_name'] = trim($_POST['full_name'] ?? '');
    $old['username']  = trim($_POST['username'] ?? '');
    $old['email']     = trim($_POST['email'] ?? '');
    $old['role']      = $_POST['role'] ?? 'staff';

    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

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

    if (!in_array($old['role'], ['admin', 'staff'], true)) {
        $errors[] = 'Choose a valid role.';
    }

    // Password is required for Add, optional for Edit
    if (!$isEdit || $password !== '' || $confirm !== '') {

        if (strlen($password) < 8 || strlen($password) > 100) {
            $errors[] = 'Password must be 8 to 100 characters.';
        }

        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }
    }

    // Check whether the user exists when editing
    if ($isEdit) {
        $check = $pdo->prepare('SELECT user_id FROM users WHERE user_id = ?');
        $check->execute([$userId]);

        if (!$check->fetch()) {
            $errors[] = 'User not found.';
        }
    }

    // Save if validation passes
    if (!$errors) {

        try {

            if ($isEdit) {

                if ($password !== '') {
                    // Update with a new password
                    $hash = password_hash($password, PASSWORD_DEFAULT);

                    $stmt = $pdo->prepare(
                        'UPDATE users
                         SET full_name = ?, username = ?, email = ?,
                             role = ?, password_hash = ?
                         WHERE user_id = ?'
                    );
                    $stmt->execute([
                        $old['full_name'],
                        $old['username'],
                        $old['email'],
                        $old['role'],
                        $hash,
                        $userId
                    ]);
                } else {
                    // Keep the existing password
                    $stmt = $pdo->prepare(
                        'UPDATE users
                         SET full_name = ?, username = ?, email = ?, role = ?
                         WHERE user_id = ?'
                    );
                    $stmt->execute([
                        $old['full_name'],
                        $old['username'],
                        $old['email'],
                        $old['role'],
                        $userId
                    ]);
                }

                $_SESSION['users_flash'] = 'User updated successfully.';

            } else {

                // Create new user
                $hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare(
                    'INSERT INTO users
                     (full_name, username, password_hash, email, role)
                     VALUES (?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    $old['full_name'],
                    $old['username'],
                    $hash,
                    $old['email'],
                    $old['role']
                ]);

                $_SESSION['users_flash'] = 'User created successfully.';
            }

            header('Location: users.php');
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {
                $errors[] = 'That username or email is already in use.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'Could not save the user. Please try again.';
            }
        }
    }

    // Save failed: keep the errors and typed values, then redirect so a refresh is safe
    $_SESSION['users_form'] = [
        'errors' => $errors,
        'old'    => $old,
        'editId' => $userId
    ];
    header('Location: users.php');
    exit;
}

// Get users from database
$stmt = $pdo->query(
    "SELECT user_id, full_name AS name, username, email, role
     FROM users
     ORDER BY role ASC"
);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Users';
$activeNav = 'users';

require VIEW_PATH . '/admin/users.php';