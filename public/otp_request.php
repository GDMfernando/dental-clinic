<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/api.php';
require_once __DIR__ . '/../config/mailer.php';
require_once __DIR__ . '/../config/otp.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJson(405, ['error' => 'Use POST.']);
}
$input = json_decode(file_get_contents('php://input'), true);
$token = is_array($input) ? (string) ($input['token'] ?? '') : '';
if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
    sendJson(404, ['error' => 'Appointment not found.']);
}

$stmt = $pdo->prepare(
    "SELECT a.appointment_id, a.status, a.appointment_date, a.time_slot,
            a.booking_reference, p.email, p.full_name
     FROM appointments a JOIN patients p ON p.patient_id = a.patient_id
     WHERE a.booking_token = ?"
);
$stmt->execute([$token]);
$appt = $stmt->fetch();
if (!$appt) {
    sendJson(404, ['error' => 'Appointment not found.']);
}
if ($appt['status'] !== 'booked') {
    sendJson(409, ['error' => 'Only a booked appointment that has not been checked in can be cancelled.']);
}
if (strtotime($appt['appointment_date'] . ' ' . $appt['time_slot']) <= time()) {
    sendJson(409, ['error' => 'This appointment time has already passed.']);
}

$code = createOtp($pdo, (int) $appt['appointment_id'], 'cancel');
sendMail($appt['email'], 'Code to cancel your appointment',
    '<p>Hello ' . e($appt['full_name']) . ', your code to cancel booking '
  . e($appt['booking_reference']) . ' is <b>' . $code . '</b>. It expires in 10 minutes.</p>');

sendJson(200, ['sent' => true]);