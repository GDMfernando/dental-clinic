<?php
require_once __DIR__ . '/mailer.php';

function appLink(?string $token): string
{
    $file = __DIR__ . '/mail.php';
    $cfg = is_file($file) ? require $file : [];
    $base = rtrim($cfg['app_url'] ?? 'http://localhost:8080/dental-clinic/public', '/')
          . '/appointment.php';
    return $token ? $base . '?token=' . $token : $base;
}

// Emails waiting patients who have 3 or fewer people ahead. Each person only once.
function notifyTurnAlerts(PDO $pdo, int $dentistId, string $date, string $session): void
{
    $stmt = $pdo->prepare(
        "SELECT qr.queue_id, qr.notified_at, a.booking_reference, a.booking_token,
                p.full_name, p.email
         FROM queue_records qr
         JOIN appointments a ON a.appointment_id = qr.appointment_id
         JOIN patients p ON p.patient_id = a.patient_id
         WHERE a.dentist_id = ? AND a.appointment_date = ? AND qr.status = 'waiting'
           AND EXISTS (SELECT 1 FROM dentist_availability da
                       WHERE da.dentist_id = a.dentist_id AND da.`date` = a.appointment_date
                         AND da.session = ? AND a.time_slot >= da.start_time
                         AND a.time_slot < da.end_time)
         ORDER BY a.time_slot ASC, qr.check_in_time ASC"
    );
    $stmt->execute([$dentistId, $date, $session]);

    $claim   = $pdo->prepare('UPDATE queue_records SET notified_at = NOW() WHERE queue_id = ? AND notified_at IS NULL');
    $release = $pdo->prepare('UPDATE queue_records SET notified_at = NULL WHERE queue_id = ?');

    foreach ($stmt->fetchAll() as $ahead => $w) {   // $ahead = people waiting in front
        if ($ahead > 3) break;
        if ($w['notified_at'] !== null) continue;

        $claim->execute([$w['queue_id']]);
        if ($claim->rowCount() !== 1) continue;      // already taken, do not email twice

        $line = $ahead === 0 ? 'You are <b>next</b>.' : "There are <b>$ahead</b> patient(s) ahead of you.";
        $ok = sendMail($w['email'], $ahead === 0 ? 'You are next in the queue' : 'Your turn is coming up',
            '<p>Hello ' . e($w['full_name']) . ',</p><p>' . $line . ' Please be ready at the clinic.</p>'
          . '<p><a href="' . e(appLink($w['booking_token'])) . '">Follow the queue</a></p>');
        if (!$ok) {
            $release->execute([$w['queue_id']]);     // try again on the next call
        }
    }
}

// Emails a session's patients when the dentist is late, unavailable, or arrives after being late.
function notifyDentistStatus(PDO $pdo, int $dentistId, string $date, string $session,
                             string $new, string $old): void
{
    if ($new === $old) return;
    $late = in_array($old, ['delayed', 'not_available'], true);
    $texts = [
        'delayed'       => ['Your dentist is running late', 'is running late. We are sorry. Your place in the queue is kept.'],
        'not_available' => ['Your dentist is not available', 'is not available for this session. Please contact the clinic.'],
        'arrived'       => ['Your dentist has arrived', 'has arrived and the session is under way.'],
    ];
    if (!isset($texts[$new]) || ($new === 'arrived' && !$late)) return;

    $stmt = $pdo->prepare(
        "SELECT a.booking_reference, a.booking_token, p.full_name, p.email, d.full_name AS dentist
         FROM appointments a
         JOIN patients p ON p.patient_id = a.patient_id
         JOIN dentists d ON d.dentist_id = a.dentist_id
         WHERE a.dentist_id = ? AND a.appointment_date = ? AND a.status IN ('booked','checked_in')
           AND EXISTS (SELECT 1 FROM dentist_availability da
                       WHERE da.dentist_id = a.dentist_id AND da.`date` = a.appointment_date
                         AND da.session = ? AND a.time_slot >= da.start_time
                         AND a.time_slot < da.end_time)"
    );
    $stmt->execute([$dentistId, $date, $session]);

    foreach ($stmt->fetchAll() as $w) {
        sendMail($w['email'], $texts[$new][0],
            '<p>Hello ' . e($w['full_name']) . ',</p><p>' . e($w['dentist']) . ' ' . $texts[$new][1] . '</p>'
          . '<p>Booking ' . e($w['booking_reference']) . '</p>'
          . '<p><a href="' . e(appLink($w['booking_token'])) . '">Open your appointment page</a></p>');
    }
}