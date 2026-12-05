<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

$activeNav = 'dentists';
// Staff and admin can add or edit availability
requireLogin(['staff', 'admin']);

$errors = [];
$editId = isset($_GET['id']) ? (int) $_GET['id'] : 0;   // 0 means "add new"
$old    = [
    'date'          => '',
    'session'       => 'morning',
    'start_time'    => '',
    'end_time'      => '',
    'slot_duration' => '15',
    'status'        => 'available',
];

$dentistId = (int) ($_GET['dentist_id'] ?? 0);
// The dentist this availability 
$stmt = $pdo->prepare('SELECT dentist_id, full_name FROM dentists WHERE dentist_id = ? AND is_active = 1');
$stmt->execute([$dentistId]);
$dentist = $stmt->fetch();

if (!$dentist) {
    $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Please choose an active dentist first.'];
    header('Location: ../admin/dentists.php');
    exit;
}

// Update mode: load the existing row into the form
if ($editId > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $stmt = $pdo->prepare(
        'SELECT `date`, session, start_time, end_time, slot_duration, status
 FROM dentist_availability WHERE availability_id = ? AND dentist_id = ?'
    );
    $stmt->execute([$editId, $dentistId]);
    $row = $stmt->fetch();

    if (!$row) {
        $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Availability not found.'];
        header('Location: availability.php?dentist_id=' . $dentistId);
        exit;
    }
    $old = [
        'date'          => $row['date'],
        'session'       => $row['session'],
        'start_time'    => substr($row['start_time'], 0, 5),
        'end_time'      => substr($row['end_time'], 0, 5),
        'slot_duration' => (string) $row['slot_duration'],
        'status'        => $row['status'],
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $editId = (int) ($_POST['availability_id'] ?? 0);
    foreach (array_keys($old) as $key) {
        $old[$key] = trim($_POST[$key] ?? '');
    }

    $d = DateTime::createFromFormat('Y-m-d', $old['date']);
    if (!$d || $d->format('Y-m-d') !== $old['date']) {
        $errors[] = 'Enter a valid date.';
    } elseif ($editId === 0 && $old['date'] < date('Y-m-d')) {
        $errors[] = 'The date cannot be in the past.';
    }

    if (!in_array($old['session'], ['morning', 'evening'], true)) {
        $errors[] = 'Choose a valid session.';
    }

    $timePattern = '/^([01][0-9]|2[0-3]):[0-5][0-9]$/';
    if (!preg_match($timePattern, $old['start_time']) || !preg_match($timePattern, $old['end_time'])) {
        $errors[] = 'Enter valid start and end times.';
    } elseif ($old['end_time'] <= $old['start_time']) {
        $errors[] = 'The end time must be later than the start time.';
    }

    if (!in_array($old['slot_duration'], ['10', '15', '20', '30'], true)) {
        $errors[] = 'Choose a valid slot duration.';
    }
    if (!in_array($old['status'], ['available', 'not_available'], true)) {
        $errors[] = 'Choose a valid status.';
    }

    if (!$errors) {
        try {
            if ($editId > 0) {
                // Update
                $stmt = $pdo->prepare(
                    'UPDATE dentist_availability
     SET `date` = ?, session = ?, start_time = ?,
         end_time = ?, slot_duration = ?, status = ?
     WHERE availability_id = ? AND dentist_id = ?'
                );
                $stmt->execute([
                    $old['date'],
                    $old['session'],
                    $old['start_time'],
                    $old['end_time'],
                    (int) $old['slot_duration'],
                    $old['status'],
                    $editId,
                    $dentistId,
                ]);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Availability updated.'];
            } else {
                // Create
                $stmt->execute([
                    $dentistId,
                    $old['date'],
                    $old['session'],
                    $old['start_time'],
                    $old['end_time'],
                    (int) $old['slot_duration'],
                    $old['status'],
                ]);
                $stmt->execute([
                    (int) $old['dentist_id'],
                    $old['date'],
                    $old['session'],
                    $old['start_time'],
                    $old['end_time'],
                    (int) $old['slot_duration'],
                    $old['status'],
                ]);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Availability added.'];
            }

            header('Location: availability.php?dentist_id=' . $dentistId);
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                // uq_avail: same dentist, date and session already exists
                $errors[] = 'This dentist already has availability for that date and session.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'Could not save the availability. Please try again.';
            }
        }
    }
}

$pageTitle = $editId > 0 ? 'Edit Availability' : 'Add Availability';
require VIEW_PATH . '/staff/availability_form.php';
