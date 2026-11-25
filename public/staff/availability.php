<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

// Staff and admin can manage availability
requireLogin(['staff', 'admin']);

// Delete (sent by POST from the list page)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];

    try {
        $stmt = $pdo->prepare('DELETE FROM dentist_availability WHERE availability_id = ?');
        $stmt->execute([$id]);

        $_SESSION['flash'] = $stmt->rowCount() > 0
            ? ['type' => 'success', 'msg' => 'Availability deleted.']
            : ['type' => 'danger',  'msg' => 'Availability not found.'];
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Could not delete the availability.'];
    }

    // Redirect so a page refresh does not repeat the delete
    header('Location: availability.php');
    exit;
}

// Show a message left by add, edit or delete, once
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Read: all availability rows with the dentist's name
$rows = $pdo->query(
    'SELECT a.availability_id, a.`date`, a.session, a.start_time, a.end_time,
            a.slot_duration, a.status, d.full_name
     FROM dentist_availability a
     JOIN dentists d ON d.dentist_id = a.dentist_id
     WHERE d.is_active = 1
     ORDER BY a.`date`, a.start_time'
)->fetchAll();

$pageTitle = 'Dentist Availability';
require VIEW_PATH . '/staff/availability.php';