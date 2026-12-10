<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

// Only a logged-in admin can manage dentists
requireLogin(['staff', 'admin']);
$isAdmin = ($_SESSION['role'] == 'admin');

if ($isAdmin && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dentist_id'])) {
    $id = (int) $_POST['dentist_id'];

    if ($_POST['do'] == 'deactivate') {
        // refuse if there are upcoming appointments that are not cancelled
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM appointments
             WHERE dentist_id = ? AND appointment_date >= CURDATE() AND status <> 'cancelled'"
        );
        $stmt->execute([$id]);

        if ($stmt->fetchColumn() > 0) {
            $_SESSION['flash'] = ['type' => 'danger',
                'msg' => 'This dentist has upcoming appointments. Cancel or move them first.'];
        } else {
            $stmt = $pdo->prepare('UPDATE dentists SET is_active = 0 WHERE dentist_id = ?');
            $stmt->execute([$id]);
            $_SESSION['flash'] = ['type' => 'success',
                'msg' => 'Dentist removed. Past appointment history is kept.'];
        }
    } elseif ($_POST['do'] == 'restore') {
        $stmt = $pdo->prepare('UPDATE dentists SET is_active = 1 WHERE dentist_id = ?');
        $stmt->execute([$id]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Dentist restored.'];
    }

    header('Location: dentists.php');
    exit;
}

// Show a message left by add, edit or delete, once
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Filter: both boxes ticked by default, so the full list shows first
$filtered     = isset($_GET['filter']);
$showActive   = !$filtered || isset($_GET['active']);
$showInactive = !$filtered || isset($_GET['inactive']);
if (!$isAdmin) {
    $showActive   = true;
    $showInactive = false;
}

$dentists = [];
$where = [];
if ($showActive)   { $where[] = 'is_active = 1'; }
if ($showInactive) { $where[] = 'is_active = 0'; }
// Read
if ($where) {
    $sql = 'SELECT dentist_id, full_name, contact_number, email, is_active
            FROM dentists
            WHERE ' . implode(' OR ', $where) . '
            ORDER BY is_active DESC, full_name';
    $dentists = $pdo->query($sql)->fetchAll();
}

$pageTitle = 'Dentists';
require VIEW_PATH . '/admin/dentists.php';