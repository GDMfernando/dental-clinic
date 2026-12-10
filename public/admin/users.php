
<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

requireLogin(['admin']);

// Initialize variables
$errors = [];
$success = false;
$successMessage = '';

$old = [
    'full_name' => '',
    'username' => '',
    'email' => '',
    'role' => 'staff'
];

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

    // Password validation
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
        $check = $pdo->prepare(
            'SELECT user_id FROM users WHERE user_id = ?'
        );
        $check->execute([$userId]);

        if (!$check->fetch()) {
            $errors[] = 'User not found.';
        }
    }

    // Save if validation passes
    if (!$errors) {

        try {

            if ($isEdit) {

                // Update user with a new password if provided
                if ($password !== '') {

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

                $success = true;
                $successMessage = 'User updated successfully.';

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

                $success = true;
                $successMessage = 'User created successfully.';
            }

            // Reset form values
            $old = [
                'full_name' => '',
                'username' => '',
                'email' => '',
                'role' => 'staff'
            ];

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
