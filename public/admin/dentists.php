<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

// Only a logged-in admin can manage dentists
requireLogin(['admin']);

// Delete (sent by POST from the list page)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];

    try {
        $stmt = $pdo->prepare('DELETE FROM dentists WHERE dentist_id = ?');
        $stmt->execute([$id]);

        $_SESSION['flash'] = $stmt->rowCount() > 0
            ? ['type' => 'success', 'msg' => 'Dentist deleted.']
            : ['type' => 'danger',  'msg' => 'Dentist not found.'];
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            // Foreign key: the dentist still has appointments
            $_SESSION['flash'] = ['type' => 'danger',
                'msg' => 'Cannot delete this dentist because they have appointments.'];
        } else {
            error_log($e->getMessage());
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Could not delete the dentist.'];
        }
    }

    // Redirect so a page refresh does not repeat the delete
    header('Location: dentists.php');
    exit;
}

// Show a message left by add, edit or delete, once
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Read: all dentists
$dentists = $pdo->query(
    'SELECT dentist_id, full_name, contact_number, email
     FROM dentists ORDER BY full_name'
)->fetchAll();

$pageTitle = 'Dentists';
require VIEW_PATH . '/admin/dentists.php';