<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/slots.php';
require_once __DIR__ . '/../config/api.php';

// Only GET is allowed
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendJson(405, ['error' => 'Use GET.']);
}

$dentistId = (int) ($_GET['dentist_id'] ?? 0);
$date      = $_GET['date'] ?? '';
$session   = $_GET['session'] ?? '';

// 1. Validate the input (400)
if ($dentistId <= 0) {
    sendJson(400, ['error' => 'dentist_id is required.']);
}

$d = DateTime::createFromFormat('Y-m-d', $date);
if (!$d || $d->format('Y-m-d') !== $date) {
    sendJson(400, ['error' => 'date must be in the format YYYY-MM-DD.']);
}
if ($date < date('Y-m-d')) {
    sendJson(400, ['error' => 'date cannot be in the past.']);
}

if ($session !== 'morning' && $session !== 'evening') {
    sendJson(400, ['error' => 'session must be morning or evening.']);
}

// 2. The dentist must exist and be active (404)
$stmt = $pdo->prepare('SELECT dentist_id FROM dentists WHERE dentist_id = ? AND is_active = 1');
$stmt->execute([$dentistId]);
if (!$stmt->fetch()) {
    sendJson(404, ['error' => 'Dentist not found.']);
}

// 3. Get the free times for that dentist and date (200)
$slotsBySession = getFreeSlots($pdo, $date, $dentistId);
$slots = $slotsBySession[$session] ?? [];
// Booked times for this dentist, date and session (cancelled ones are free again)
$stmt = $pdo->prepare(
    "SELECT DISTINCT TIME_FORMAT(a.time_slot, '%H:%i')
     FROM appointments a
     JOIN dentist_availability da
       ON da.dentist_id = a.dentist_id AND da.`date` = a.appointment_date
      AND da.session = ? AND a.time_slot >= da.start_time AND a.time_slot < da.end_time
     WHERE a.dentist_id = ? AND a.appointment_date = ? AND a.status <> 'cancelled'"
);
$stmt->execute([$session, $dentistId, $date]);
$booked = $stmt->fetchAll(PDO::FETCH_COLUMN);

sendJson(200, [
    'dentist_id' => $dentistId,
    'date'       => $date,
    'session'    => $session,
    'booked' => $booked,
    'slots'      => $slots
]);
