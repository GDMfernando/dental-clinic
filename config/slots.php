<?php
function getFreeSlots($pdo, $date, $dentistId = 0)
{
    $pdo->exec("DELETE FROM appointments
            WHERE status = 'pending_verification'
              AND created_at < (NOW() - INTERVAL 15 MINUTE)");
    $slotsBySession = [];
    // 1. times already booked (not cancelled), trimmed to HH:MM
    $sql = "SELECT time_slot FROM appointments
            WHERE appointment_date = ? AND status <> 'cancelled'";
    $params = [$date];
    if ($dentistId > 0) {
        $sql = $sql . " AND dentist_id = ?";
        $params[] = $dentistId;
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $booked = [];
    foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $t) {
        $booked[] = substr($t, 0, 5);
    }

    // 2. that day's availability rows, active dentists only
    $sql = "SELECT a.start_time, a.end_time, a.slot_duration, a.session
            FROM dentist_availability a
            JOIN dentists d ON d.dentist_id = a.dentist_id
            WHERE a.`date` = ? AND a.status = 'available' AND d.is_active = 1";
    $params = [$date];
    if ($dentistId > 0) {
        $sql = $sql . " AND a.dentist_id = ?";
        $params[] = $dentistId;
    }
    $sql = $sql . " ORDER BY a.start_time";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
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

    return $slotsBySession;
}
