<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/api.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendJson(405, ['error' => 'Use GET.']);
}

$token = (string) ($_GET['token'] ?? '');
if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
    sendJson(404, ['error' => 'Appointment not found.']);
}

// The appointment, its queue record (if checked in), and the dentist's session status
$stmt = $pdo->prepare(
    "SELECT a.dentist_id, a.appointment_date, qr.queue_number, qr.status AS queue_status,
            da.session, da.attendance_status
     FROM appointments a
     LEFT JOIN queue_records qr ON qr.appointment_id = a.appointment_id
     LEFT JOIN dentist_availability da
            ON da.dentist_id = a.dentist_id AND da.`date` = a.appointment_date
           AND a.time_slot >= da.start_time AND a.time_slot < da.end_time
     WHERE a.booking_token = ?"
);
$stmt->execute([$token]);
$row = $stmt->fetch();
if (!$row) {
    sendJson(404, ['error' => 'Appointment not found.']);
}

$labels = [
    'not_arrived'   => 'Not arrived yet',
    'arrived'       => 'Arrived',
    'delayed'       => 'Running late',
    'not_available' => 'Not available',
];
$out = [
    'checked_in'     => $row['queue_number'] !== null,
    'state'          => 'not_checked_in',
    'queue_number'   => null,
    'patients_ahead' => null,
    'now_serving'    => null,
    'dentist_status' => $labels[$row['attendance_status'] ?? ''] ?? 'Not arrived yet',
];

if ($row['queue_number'] !== null) {
    $out['queue_number'] = (int) $row['queue_number'];
    $out['state'] = in_array($row['queue_status'], ['in_consultation', 'completed'], true)
        ? $row['queue_status'] : 'waiting';

    if ($row['session'] !== null) {
        // Same dentist, same day, same session
        $base = "FROM queue_records q
                 JOIN appointments a2 ON a2.appointment_id = q.appointment_id
                 JOIN dentist_availability d
                      ON d.dentist_id = a2.dentist_id AND d.`date` = a2.appointment_date
                     AND d.session = ? AND a2.time_slot >= d.start_time AND a2.time_slot < d.end_time
                 WHERE a2.dentist_id = ? AND a2.appointment_date = ?";
        $args = [$row['session'], $row['dentist_id'], $row['appointment_date']];

        $stmt = $pdo->prepare("SELECT COUNT(*) $base AND q.status = 'waiting' AND q.queue_number < ?");
        $stmt->execute(array_merge($args, [$row['queue_number']]));
        $out['patients_ahead'] = (int) $stmt->fetchColumn();

        $stmt = $pdo->prepare("SELECT MAX(q.queue_number) $base AND q.status = 'in_consultation'");
        $stmt->execute($args);
        $serving = $stmt->fetchColumn();
        $out['now_serving'] = $serving ? (int) $serving : null;
    }
}

header('Cache-Control: no-store');
sendJson(200, $out);