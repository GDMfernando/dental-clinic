<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

requireLogin(['staff', 'admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/staff/queue.php');
    exit;
}

$appointmentIds = $_POST['appointment_ids'] ?? [];

if (!is_array($appointmentIds)) {
    $appointmentIds = [];
}

$appointmentIds = array_values(array_unique(array_filter(
    array_map('intval', $appointmentIds),
    fn($id) => $id > 0
)));

$redirectParams = [
    'dentist_id' => (int)($_POST['dentist_id'] ?? 0),
    'date'       => $_POST['date'] ?? date('Y-m-d'),
    'session'    => $_POST['session'] ?? 'morning',
    'status'     => $_POST['status'] ?? 'all'
];

$redirectUrl = BASE_URL . '/staff/queue.php?' . http_build_query($redirectParams);

if (empty($appointmentIds)) {
    $_SESSION['queue_message'] = 'Please select at least one appointment.';
    header('Location: ' . $redirectUrl);
    exit;
}

try {
    $pdo->beginTransaction();

    $checkedIn = 0;

    foreach ($appointmentIds as $appointmentId) {
        // Get the appointment details.
        $stmt = $pdo->prepare(
            "SELECT dentist_id, appointment_date, time_slot, status
 FROM appointments
 WHERE appointment_id = ?"
        );
        $stmt->execute([$appointmentId]);
        $appointment = $stmt->fetch(PDO::FETCH_ASSOC);

        // Only booked appointments can be checked in.
        if (!$appointment || $appointment['status'] !== 'booked') {
            continue;
        }

        // Only today's appointments can be checked in.
        if ($appointment['appointment_date'] !== date('Y-m-d')) {
            continue;
        }

        // Lock the availability record to avoid duplicate queue numbers.
$stmt = $pdo->prepare(
    "SELECT availability_id, session,
     FLOOR((TIME_TO_SEC(?) - TIME_TO_SEC(start_time)) / (slot_duration * 60)) + 1 AS slot_no
     FROM dentist_availability
     WHERE dentist_id = ?
       AND `date` = ?
       AND ? >= start_time
       AND ? <  end_time
     FOR UPDATE"
);
        $stmt->execute([
            $appointment['time_slot'],
    $appointment['dentist_id'],
    $appointment['appointment_date'],
    $appointment['time_slot'],
    $appointment['time_slot']
]);
$availability = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$availability) {
    continue;
}

       $queueNumber = (int) $availability['slot_no'];

        // Add the patient to the waiting queue.
        $stmt = $pdo->prepare(
            "INSERT INTO queue_records
                (appointment_id, queue_number, check_in_time, status)
             VALUES (?, ?, NOW(), 'waiting')"
        );
        $stmt->execute([$appointmentId, $queueNumber]);

        // Update the appointment status.
        $stmt = $pdo->prepare(
            "UPDATE appointments
             SET status = 'checked_in'
             WHERE appointment_id = ?"
        );
        $stmt->execute([$appointmentId]);

        $checkedIn++;
    }

    $pdo->commit();

    $_SESSION['queue_message'] = $checkedIn > 0
        ? $checkedIn . ' appointment(s) checked in successfully.'
        : 'No booked appointments were selected.';
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $_SESSION['queue_message'] = 'Unable to check in the selected appointments.';
}

header('Location: ' . $redirectUrl);
exit;
