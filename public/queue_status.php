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
    "SELECT a.dentist_id, a.appointment_date, a.time_slot, a.status AS appt_status,
            qr.queue_number, qr.status AS queue_status,
            da.session, da.attendance_status,
FLOOR((TIME_TO_SEC(a.time_slot) - TIME_TO_SEC(da.start_time)) / (da.slot_duration * 60)) + 1 AS slot_no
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
    'checked_in'      => $row['queue_number'] !== null,
    'state'           => 'not_checked_in',
    'queue_number'    => null,
    'patients_ahead'  => null,
    'now_serving'     => null,
    'position' => null, 
    'is_estimate' => false,
    'dentist_status'  => $labels[$row['attendance_status'] ?? ''] ?? 'Not arrived yet',
];

$checkedIn = $row['queue_number'] !== null;
if ($checkedIn) {
    $out['queue_number'] = (int) $row['queue_number'];
    $out['position']     = (int) $row['queue_number'];
    $out['state'] = in_array($row['queue_status'], ['in_consultation', 'completed'], true)
        ? $row['queue_status'] : 'waiting';
}

if ($row['session'] !== null && ($checkedIn || $row['appt_status'] === 'booked')) {
    // Same dentist, same day, same session
    $join  = "JOIN dentist_availability d
                   ON d.dentist_id = a2.dentist_id AND d.`date` = a2.appointment_date
                  AND d.session = ? AND a2.time_slot >= d.start_time AND a2.time_slot < d.end_time";
    $where = "WHERE a2.dentist_id = ? AND a2.appointment_date = ?";
    $args  = [$row['session'], $row['dentist_id'], $row['appointment_date']];

    // Now serving: same for everyone
    $stmt = $pdo->prepare(
        "SELECT MAX(q.queue_number)
         FROM queue_records q
         JOIN appointments a2 ON a2.appointment_id = q.appointment_id
         $join $where AND q.status = 'in_consultation'"
    );
    $stmt->execute($args);
    $serving = $stmt->fetchColumn();
    $out['now_serving'] = $serving ? (int) $serving : null;

    if ($checkedIn) {
        // Exact: waiting patients with a lower queue number
        $stmt = $pdo->prepare(
            "SELECT COUNT(*)
             FROM queue_records q
             JOIN appointments a2 ON a2.appointment_id = q.appointment_id
             $join $where AND q.status = 'waiting' AND a2.time_slot < ?"
        );
        $stmt->execute(array_merge($args, [$row['time_slot']]));
        $out['patients_ahead'] = (int) $stmt->fetchColumn();
    } else {
        // Estimate: earlier time slots that are still active
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM appointments a2
             $join $where AND a2.time_slot < ?
               AND a2.status IN ('booked','checked_in','in_consultation')"
        );
        $stmt->execute(array_merge($args, [$row['time_slot']]));
        $out['patients_ahead'] = (int) $stmt->fetchColumn();
        $out['position'] = (int) $row['slot_no'];
        $out['is_estimate']    = true;
    }
}

header('Cache-Control: no-store');
sendJson(200, $out);