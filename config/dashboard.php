<?php
function getDashboardData(PDO $pdo): array
{
    $today = date('Y-m-d');

    $total = $pdo->prepare("SELECT COUNT(*) FROM appointments
                            WHERE appointment_date = ? AND status <> 'cancelled'");
    $total->execute([$today]);
    $todayTotal = (int) $total->fetchColumn();

    $done = $pdo->prepare("SELECT COUNT(*) FROM appointments
                           WHERE appointment_date = ? AND status = 'completed'");
    $done->execute([$today]);
    $todayDone = (int) $done->fetchColumn();

    $waiting = $pdo->prepare("SELECT COUNT(*) FROM queue_records qr
                              JOIN appointments a ON a.appointment_id = qr.appointment_id
                              WHERE a.appointment_date = ? AND qr.status = 'waiting'");
    $waiting->execute([$today]);

    $serving = $pdo->prepare("SELECT qr.queue_number FROM queue_records qr
                              JOIN appointments a ON a.appointment_id = qr.appointment_id
                              WHERE a.appointment_date = ? AND a.status = 'in_consultation'
                              ORDER BY qr.queue_number LIMIT 1");
    $serving->execute([$today]);
    $servingNo = $serving->fetchColumn();

    $next = $pdo->prepare("SELECT qr.queue_number, p.full_name AS name,
                                  TIME_FORMAT(a.time_slot, '%H:%i') AS time
                           FROM queue_records qr
                           JOIN appointments a ON a.appointment_id = qr.appointment_id
                           JOIN patients p ON p.patient_id = a.patient_id
                           WHERE a.appointment_date = ? AND qr.status = 'waiting'
                           ORDER BY qr.queue_number LIMIT 3");
    $next->execute([$today]);
    $nextRows = $next->fetchAll(PDO::FETCH_ASSOC);

    $status = $pdo->prepare("SELECT attendance_status FROM dentist_availability
                             WHERE `date` = ? ORDER BY start_time LIMIT 1");
    $status->execute([$today]);
    $attendance = $status->fetchColumn() ?: 'not_arrived';

    return [
        'todayTotal'  => $todayTotal,
        'todayDone'   => $todayDone,
        'percentDone' => $todayTotal > 0 ? round($todayDone / $todayTotal * 100) : 0,
        'waiting'     => (int) $waiting->fetchColumn(),
        'nowServing'  => $servingNo ? str_pad((string) $servingNo, 3, '0', STR_PAD_LEFT) : '-',
        'nextPatients' => array_map(fn($r) => [
            'no'   => str_pad((string) $r['queue_number'], 3, '0', STR_PAD_LEFT),
            'name' => $r['name'],
            'time' => $r['time'],
        ], $nextRows),
        'dentistStatus' => [
            'arrived'       => ['Arrived', 'success'],
            'delayed'       => ['Delayed', 'warning'],
            'not_available' => ['Not available', 'danger'],
            'not_arrived'   => ['Not arrived', 'secondary'],
        ][$attendance],
        'dentistCount' => (int) $pdo->query("SELECT COUNT(*) FROM dentists WHERE is_active = 1")->fetchColumn(),
        'staffCount'   => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'staff'")->fetchColumn(),
    ];
}