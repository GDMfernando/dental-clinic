<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';

$pageTitle = 'Dental Clinic';
$activeNav = 'home';
$date = $_GET['date'] ?? '';

$error = '';
$slotsBySession = [];
$dateValid = false;

if ($date !== '') {
    if (date('Y-m-d', strtotime($date)) !== $date) {
        $error = 'Please choose a valid date.';
    } elseif ($date < date('Y-m-d')) {
        $error = 'Please choose today or a future date.';
    } else {
        $dateValid = true;
    }
}

$stmt = $pdo->prepare(
    "SELECT a.start_time, a.end_time, a.slot_duration, a.session
 FROM dentist_availability a
 JOIN dentists d ON d.dentist_id = a.dentist_id
 WHERE a.`date` = ? AND a.status = 'available' AND d.is_active = 1
 ORDER BY a.start_time"
);

$stmt2 = $pdo->prepare(
    "SELECT time_slot FROM appointments
     WHERE appointment_date = ? AND status <> 'cancelled'"
);

if ($dateValid) {
    // 1. times already booked, trimmed to HH:MM
    $stmt2->execute([$date]);
    $booked = [];
    foreach ($stmt2->fetchAll(PDO::FETCH_COLUMN) as $t) {
        $booked[] = substr($t, 0, 5);
    }

    // 2. that day's availability rows
    $stmt->execute([$date]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. build the free slots
    foreach ($rows as $row) {
        $time = strtotime($date . ' ' . $row['start_time']);
        $end  = strtotime($date . ' ' . $row['end_time']);
        $step = $row['slot_duration'] * 60;

        while ($time + $step <= $end) {
            $label = date('H:i', $time);

            if (!in_array($label, $booked, true) && $time > time()) {
                $slotsBySession[$row['session']][] = $label;
            }

            $time = $time + $step;
        }
    }
}

require VIEW_PATH . '/patient/home.php';
