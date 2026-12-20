<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/notify.php';

requireLogin(['staff', 'admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/staff/queue.php');
    exit;
}

$dentistId = (int) ($_POST['dentist_id'] ?? 0);
$date = $_POST['date'] ?? date('Y-m-d');
$session = $_POST['session'] ?? 'morning';
$status = $_POST['status'] ?? 'all';

$redirectUrl = BASE_URL . '/staff/queue.php?' . http_build_query([
    'dentist_id' => $dentistId,
    'date' => $date,
    'session' => $session,
    'status' => $status
]);

if (
    $dentistId <= 0 ||
    !in_array($session, ['morning', 'evening'], true)
) {
    $_SESSION['queue_message'] = 'Invalid queue details.';
    header('Location: ' . $redirectUrl);
    exit;
}

if ($date !== date('Y-m-d')) {
    $_SESSION['queue_message'] = "You can only call patients from today's queue.";
    header('Location: ' . $redirectUrl);
    exit;
}

try {
    $pdo->beginTransaction();

    // Lock the dentist's availability record.
    $stmt = $pdo->prepare("
        SELECT availability_id
        FROM dentist_availability
        WHERE dentist_id = ?
          AND `date` = ?
          AND session = ?
        FOR UPDATE
    ");

    $stmt->execute([$dentistId, $date, $session]);

    if (!$stmt->fetch()) {
        throw new RuntimeException('No availability record found.');
    }

    // Find the next waiting patient first.
    $stmt = $pdo->prepare("
        SELECT qr.queue_id, qr.appointment_id
        FROM queue_records qr
        JOIN appointments a
            ON a.appointment_id = qr.appointment_id
        WHERE a.dentist_id = ?
          AND a.appointment_date = ?
          AND qr.status = 'waiting'
          AND a.status = 'checked_in'
          AND EXISTS (
              SELECT 1
              FROM dentist_availability da
                            WHERE da.dentist_id = a.dentist_id
                AND da.`date` = a.appointment_date
                AND da.session = ?
                AND a.time_slot >= da.start_time
                AND a.time_slot <  da.end_time
          )
        ORDER BY qr.queue_number ASC
        LIMIT 1
        FOR UPDATE
    ");

    $stmt->execute([$dentistId, $date, $session]);
    $nextPatient = $stmt->fetch(PDO::FETCH_ASSOC);

    // If nobody is waiting, do not change the current patient.
    if (!$nextPatient) {
        $pdo->commit();

        $_SESSION['queue_message'] = 'There are no more patients waiting.';
        header('Location: ' . $redirectUrl);
        exit;
    }

    // Complete the currently served patient.
    $stmt = $pdo->prepare("
        UPDATE queue_records qr
        JOIN appointments a
            ON a.appointment_id = qr.appointment_id
        SET
            qr.status = 'completed',
            a.status = 'completed'
        WHERE a.dentist_id = ?
          AND a.appointment_date = ?
          AND qr.status = 'in_consultation'
          AND EXISTS (
              SELECT 1
              FROM dentist_availability da
                            WHERE da.dentist_id = a.dentist_id
                AND da.`date` = a.appointment_date
                AND da.session = ?
                AND a.time_slot >= da.start_time
                AND a.time_slot <  da.end_time
          )
    ");

    $stmt->execute([$dentistId, $date, $session]);

    // Move the next patient into consultation.
    $stmt = $pdo->prepare("
        UPDATE queue_records
        SET status = 'in_consultation'
        WHERE queue_id = ?
    ");

    $stmt->execute([$nextPatient['queue_id']]);

    $stmt = $pdo->prepare("
        UPDATE appointments
        SET status = 'in_consultation'
        WHERE appointment_id = ?
    ");

    $stmt->execute([$nextPatient['appointment_id']]);

    $pdo->commit();

    $_SESSION['queue_message'] = 'Next patient called successfully.';
    try {
    notifyTurnAlerts($pdo, $dentistId, $date, $session);
} catch (Throwable $mailError) {
    error_log('Turn alerts failed: ' . $mailError->getMessage());
}
} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $_SESSION['queue_message'] = 'Unable to call the next patient.';
}

header('Location: ' . $redirectUrl);
exit;
