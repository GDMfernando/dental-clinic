<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once VIEW_PATH . '/layouts/pagination.php';

// Staff and admin can open the appointments page
requireLogin(['staff', 'admin']);

// Show today's appointments 
if (!isset($_GET['date'])) {
    $_GET['date'] = date('Y-m-d');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ref = trim($_POST['ref'] ?? '');
    $stmt = $pdo->prepare(
        "UPDATE appointments SET status = 'cancelled'
         WHERE booking_reference = ? AND status = 'booked'"
    );
    $stmt->execute([$ref]);

    header('Location: ' . BASE_URL . '/staff/appointments.php');
    exit;
}

$where = [];
$params = [];

if (!empty($_GET['dentist_id'])) {
    $where[] = 'a.dentist_id = ?';
    $params[] = (int) $_GET['dentist_id'];
}
if (!empty($_GET['status'])) {
    $where[] = 'a.status = ?';
    $params[] = $_GET['status'];
}
if (!empty($_GET['date'])) {
    $where[] = 'a.appointment_date = ?';
    $params[] = $_GET['date'];
}
if (!empty($_GET['session']) && in_array($_GET['session'], ['morning', 'evening'], true)) {
    $where[] = "EXISTS (SELECT 1 FROM dentist_availability da
                WHERE da.dentist_id = a.dentist_id
                  AND da.`date` = a.appointment_date
                  AND da.session = ?
                  AND a.time_slot >= da.start_time
                  AND a.time_slot < da.end_time)";
    $params[] = $_GET['session'];
}

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = $pdo->prepare(
    "SELECT a.booking_reference AS ref,
            p.full_name         AS patient,
            DATE_FORMAT(a.appointment_date, '%d.%m.%Y') AS date,
            TIME_FORMAT(a.time_slot, '%H:%i')           AS time,
            a.status
     FROM appointments a
     JOIN patients p ON p.patient_id = a.patient_id
     $whereSql
     ORDER BY a.appointment_date DESC, a.time_slot ASC"
);
$stmt->execute($params);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

$dentists = $pdo->query('SELECT dentist_id, full_name FROM dentists ORDER BY full_name')
    ->fetchAll(PDO::FETCH_ASSOC);

$pg = paginate($appointments, 10);
$appointments = $pg['items'];
$pageTitle = 'Appointments';
$activeNav = 'appointments';

require VIEW_PATH . '/staff/appointments.php';
