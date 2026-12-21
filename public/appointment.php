<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';

// Get and validate the booking token
$token = $_GET['token'] ?? '';

if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
    http_response_code(404);
    exit('Invalid or unavailable appointment link.');
}

// Find the appointment using its secure token
$stmt = $pdo->prepare("
    SELECT
        a.booking_reference,
        a.appointment_date,
        a.time_slot,
        a.status,
        d.full_name AS dentist_name
    FROM appointments a
    INNER JOIN dentists d ON a.dentist_id = d.dentist_id
    WHERE a.booking_token = ?
    LIMIT 1
");

$stmt->execute([$token]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);

// Check whether the appointment exists
if (!$result) {
    http_response_code(404);
    exit('Invalid or unavailable appointment link.');
}

// Prepare appointment details for the view
$appointment = [
    'reference' => $result['booking_reference'],
    'dentist'   => $result['dentist_name'],
    'date'      => date('d M Y', strtotime($result['appointment_date'])),
    'time'      => date('h:i A', strtotime($result['time_slot'])),
    'status'    => ucwords(str_replace('_', ' ', $result['status'])),
    'raw_status' => $result['status']
];

$pageTitle = 'Appointment Details';
$simpleNav = true;

require VIEW_PATH . '/patient/appointment.php';