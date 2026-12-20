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
$statusFilter = $_POST['status_filter'] ?? 'all';
$attendanceStatus = $_POST['attendance_status'] ?? '';

$allowedStatuses = [
    'not_arrived',
    'arrived',
    'delayed',
    'not_available'
];

$redirectUrl = BASE_URL . '/staff/queue.php?' . http_build_query([
    'dentist_id' => $dentistId,
    'date' => $date,
    'session' => $session,
    'status' => $statusFilter
]);

if (
    $dentistId <= 0 ||
    !in_array($session, ['morning', 'evening'], true) ||
    !in_array($attendanceStatus, $allowedStatuses, true) ||
    !DateTime::createFromFormat('Y-m-d', $date)
) {
    $_SESSION['queue_message'] = 'Invalid dentist status details.';
    header('Location: ' . $redirectUrl);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT availability_id, attendance_status
        FROM dentist_availability
        WHERE dentist_id = ?
          AND `date` = ?
          AND session = ?
    ");

    $stmt->execute([
        $dentistId,
        $date,
        $session
    ]);

    $current = $stmt->fetch(PDO::FETCH_ASSOC);
    $availabilityId = $current['availability_id'] ?? 0;
    $oldStatus = $current['attendance_status'] ?? '';

    if (!$availabilityId) {
        $_SESSION['queue_message'] = 'No matching availability session found.';
    } else {
        $stmt = $pdo->prepare("
            UPDATE dentist_availability
            SET attendance_status = ?
            WHERE availability_id = ?
        ");

        $stmt->execute([
            $attendanceStatus,
            $availabilityId
        ]);

        $_SESSION['queue_message'] = 'Dentist status saved successfully.';
        try {
            notifyDentistStatus($pdo, $dentistId, $date, $session, $attendanceStatus, $oldStatus);
        } catch (Throwable $mailError) {
            error_log('Dentist status emails failed: ' . $mailError->getMessage());
        }
    }
} catch (Throwable $e) {
    $_SESSION['queue_message'] = 'Unable to update dentist status.';
}

header('Location: ' . $redirectUrl);
exit;
