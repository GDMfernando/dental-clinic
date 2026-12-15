<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

requireLogin(['staff', 'admin']);

// Get active dentists
$stmt = $pdo->query(
    "SELECT dentist_id, full_name
     FROM dentists
     WHERE is_active = 1
     ORDER BY full_name"
);
$dentists = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Read filters
$queueDate = $_GET['date'] ?? date('Y-m-d');

$dateObject = DateTime::createFromFormat('Y-m-d', $queueDate);
if (!$dateObject || $dateObject->format('Y-m-d') !== $queueDate) {
    $queueDate = date('Y-m-d');
}

$session = strtolower($_GET['session'] ?? 'morning');
if (!in_array($session, ['morning', 'evening'], true)) {
    $session = 'morning';
}

$dentistId = (int) ($_GET['dentist_id'] ?? 0);

if ($dentistId === 0 && !empty($dentists)) {
    $dentistId = (int) $dentists[0]['dentist_id'];
}

$statusFilter = $_GET['status'] ?? 'all';

$allowedStatuses = [
    'all',
    'booked',
    'checked_in',
    'in_consultation',
    'completed'
];

if (!in_array($statusFilter, $allowedStatuses, true)) {
    $statusFilter = 'all';
}

// Get selected dentist name
$dentistName = 'No dentist available';

foreach ($dentists as $dentist) {
    if ((int) $dentist['dentist_id'] === $dentistId) {
        $dentistName = $dentist['full_name'];
        break;
    }
}

$queueDateLabel = $dateObject->format('D, d M Y');
$attendanceStatus = 'not_arrived';

if ($dentistId > 0) {
    $stmt = $pdo->prepare(
        "SELECT attendance_status
         FROM dentist_availability
         WHERE dentist_id = ? AND `date` = ? AND session = ?"
    );
    $stmt->execute([$dentistId, $queueDate, $session]);
    $attendanceStatus = $stmt->fetchColumn() ?: 'not_arrived';
}

$queue = [];
$queueDateLabel = $dateObject->format('D, d M Y');

// Get the selected dentist's attendance status
$attendanceStatus = 'not_arrived';

if ($dentistId > 0) {
    $stmt = $pdo->prepare("
        SELECT attendance_status
        FROM dentist_availability
        WHERE dentist_id = ?
          AND `date` = ?
          AND session = ?
    ");

    $stmt->execute([$dentistId, $queueDate, $session]);

    $attendanceStatus = $stmt->fetchColumn() ?: 'not_arrived';
}

$queue = [];

if ($dentistId > 0) {
    $stmt = $pdo->prepare(
        "SELECT
            a.appointment_id,
            a.status AS appointment_status,
            p.full_name AS patient,
            TIME_FORMAT(a.time_slot, '%H:%i') AS time,
            qr.queue_number,
            TIME_FORMAT(qr.check_in_time, '%H:%i') AS checkin,
            qr.status AS queue_status
         FROM appointments a
         JOIN patients p
           ON p.patient_id = a.patient_id
        JOIN dentist_availability da
           ON da.dentist_id = a.dentist_id
          AND da.`date` = a.appointment_date
          AND da.session = ?
          AND a.time_slot >= da.start_time
          AND a.time_slot <  da.end_time
         LEFT JOIN queue_records qr
           ON qr.appointment_id = a.appointment_id
         WHERE a.dentist_id = ?
           AND a.appointment_date = ?
           AND a.status NOT IN ('cancelled', 'no_show')
         ORDER BY a.time_slot ASC"
    );

    $stmt->execute([$session, $dentistId, $queueDate]);
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($appointments as $appointment) {
        $displayStatus = $appointment['appointment_status'];

        if (in_array($appointment['queue_status'], ['waiting', 'called'], true)) {
            $displayStatus = 'checked_in';
        } elseif ($appointment['queue_status'] !== null) {
            $displayStatus = $appointment['queue_status'];
        }

        // Apply the selected status filter
        if ($statusFilter !== 'all' && $displayStatus !== $statusFilter) {
            continue;
        }

        $queue[] = [
            'appointment_id' => $appointment['appointment_id'],
            'no' => $appointment['queue_number'] !== null
                ? str_pad((string) $appointment['queue_number'], 3, '0', STR_PAD_LEFT)
                : '-',
            'patient' => $appointment['patient'],
            'time' => $appointment['time'],
            'checkin' => $appointment['checkin'] ?? '-',
            'status' => $displayStatus
        ];
    }
}


// Summary counts
$counts = ['waiting' => 0, 'booked' => 0, 'done' => 0];

foreach ($queue as $row) {
    if ($row['status'] === 'checked_in') {
        $counts['waiting']++;
    } elseif ($row['status'] === 'booked') {
        $counts['booked']++;
    } elseif ($row['status'] === 'completed') {
        $counts['done']++;
    }
}

// Current patient being served
$nowServing = [
    'no' => '-',
    'patient' => 'No patient currently being served'
];

foreach ($queue as $row) {
    if ($row['status'] === 'in_consultation') {
        $nowServing = [
            'no' => $row['no'],
            'patient' => $row['patient']
        ];
        break;
    }
}
$queueDateIso = $queueDate;
$queueDate = $queueDateLabel;

$pageTitle = 'Queue Management';
require VIEW_PATH . '/staff/queue.php';
