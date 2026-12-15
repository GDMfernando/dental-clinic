
<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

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
        UPDATE dentist_availability
        SET attendance_status = ?
        WHERE dentist_id = ?
          AND `date` = ?
          AND session = ?
    ");

    $stmt->execute([
        $attendanceStatus,
        $dentistId,
        $date,
        $session
    ]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['queue_message'] = 'Dentist status updated successfully.';
    } else {
        $_SESSION['queue_message'] = 'No matching availability session found.';
    }

} catch (Throwable $e) {
    $_SESSION['queue_message'] = 'Unable to update dentist status.';
}

header('Location: ' . $redirectUrl);
exit;
