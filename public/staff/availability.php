<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

// Staff and admin can manage availability
requireLogin(['staff', 'admin']);

// Delete (sent by POST from the list page)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $dentistId = (int) ($_POST['dentist_id'] ?? 0);
    $id = (int) $_POST['delete_id'];

    try {
        $stmt = $pdo->prepare('DELETE FROM dentist_availability 
        WHERE availability_id = ? AND dentist_id = ?');
        $stmt->execute([$id, $dentistId]);

        $_SESSION['flash'] = $stmt->rowCount() > 0
            ? ['type' => 'success', 'msg' => 'Availability deleted.']
            : ['type' => 'danger',  'msg' => 'Availability not found.'];
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Could not delete the availability.'];
    }

    // Redirect so a page refresh does not repeat the delete
    header('Location: availability.php?dentist_id=' . $dentistId);
    exit;
}

// Which dentist's availability to show
$dentistId = (int) ($_GET['dentist_id'] ?? 0);

$stmt = $pdo->prepare('SELECT dentist_id, full_name FROM dentists WHERE dentist_id = ?');
$stmt->execute([$dentistId]);
$dentist = $stmt->fetch();

if (!$dentist) {
    $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Please choose a dentist first.'];
    header('Location: ../admin/dentists.php');
    exit;
}

// Show a message left by add, edit or delete, once
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Read: all availability rows with the dentist's name
$stmt = $pdo->prepare(
    'SELECT availability_id, `date`, session, start_time, end_time, slot_duration, status
     FROM dentist_availability
     WHERE dentist_id = ?
     ORDER BY `date`, start_time'
);
$stmt->execute([$dentistId]);
$rows = $stmt->fetchAll();

$pageTitle = 'Dentist Availability';
$activeNav = 'dentists';
require VIEW_PATH . '/staff/availability.php';
