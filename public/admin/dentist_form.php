<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

// Only a logged-in admin can add or edit dentists
requireLogin(['admin']);

$errors = [];
$editId = isset($_GET['id']) ? (int) $_GET['id'] : 0;   // 0 means "add new"
$old    = ['full_name' => '', 'contact_number' => '', 'email' => ''];

// Update mode: load the existing record into the form
if ($editId > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $stmt = $pdo->prepare(
        'SELECT full_name, contact_number, email FROM dentists WHERE dentist_id = ?'
    );
    $stmt->execute([$editId]);
    $row = $stmt->fetch();

    if (!$row) {
        $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Dentist not found.'];
        header('Location: dentists.php');
        exit;
    }
    $old = [
        'full_name'      => $row['full_name'],
        'contact_number' => $row['contact_number'] ?? '',
        'email'          => $row['email'] ?? '',
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $editId = (int) ($_POST['dentist_id'] ?? 0);
    $old['full_name']      = trim($_POST['full_name'] ?? '');
    $old['contact_number'] = trim($_POST['contact_number'] ?? '');
    $old['email']          = trim($_POST['email'] ?? '');

    // Server-side validation
    if (!preg_match('/^[A-Za-z. ]{2,100}$/', $old['full_name'])) {
        $errors[] = 'Name must be 2 to 100 letters.';
    }
    if (!preg_match('/^07[0-9]{8}$/', $old['contact_number'])) {
        $errors[] = 'Contact number must be 10 digits starting with 07.';
    }
    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }

    if (!$errors) {
        // Store an empty email as NULL
        $email = $old['email'] === '' ? null : $old['email'];

        try {
            if ($editId > 0) {
                // Update
                $stmt = $pdo->prepare(
                    'UPDATE dentists
                     SET full_name = ?, contact_number = ?, email = ?
                     WHERE dentist_id = ?'
                );
                $stmt->execute([$old['full_name'], $old['contact_number'], $email, $editId]);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Dentist updated.'];
            } else {
                // Create
                $stmt = $pdo->prepare(
                    'INSERT INTO dentists (full_name, contact_number, email) VALUES (?, ?, ?)'
                );
                $stmt->execute([$old['full_name'], $old['contact_number'], $email]);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Dentist added.'];
            }

            header('Location: dentists.php');
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'Could not save the dentist. Please try again.';
        }
    }
}

$pageTitle = $editId > 0 ? 'Edit Dentist' : 'Add Dentist';
require VIEW_PATH . '/admin/dentist_form.php';