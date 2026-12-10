<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

// Staff and admin can open the appointments page
requireLogin(['staff', 'admin']);

// Read appointments from the database 
$stmt = $pdo->query(
    "SELECT a.booking_reference AS ref,
            p.full_name         AS patient,
            DATE_FORMAT(a.appointment_date, '%d.%m.%Y') AS date,
            TIME_FORMAT(a.time_slot, '%H:%i')           AS time,
            a.status
     FROM appointments a
     JOIN patients p ON p.patient_id = a.patient_id
     ORDER BY a.appointment_date DESC, a.time_slot ASC"
);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Appointments';
$activeNav = 'appointments';

require VIEW_PATH . '/staff/appointments.php';