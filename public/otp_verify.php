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
if (!is_array($input)) {
    sendJson(400, ['error' => 'Send the details as JSON.']);
}

$token   = (string) ($input['token'] ?? '');
$code    = trim((string) ($input['code'] ?? ''));
$purpose = ($input['purpose'] ?? 'booking') === 'cancel' ? 'cancel' : 'booking';

if (!preg_match('/^\d{6}$/', $code)) {
    sendJson(400, ['error' => 'Enter the 6-digit code.']);
}
if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
    sendJson(404, ['error' => 'Booking not found.']);
}

$stmt = $pdo->prepare(
    "SELECT a.appointment_id, a.status, a.booking_reference, a.appointment_date, a.time_slot,
            p.email, p.full_name
     FROM appointments a JOIN patients p ON p.patient_id = a.patient_id
     WHERE a.booking_token = ?"
);
$stmt->execute([$token]);
$appt = $stmt->fetch();
if (!$appt) {
    sendJson(404, ['error' => 'Booking not found.']);
}

$needed = $purpose === 'booking' ? 'pending_verification' : 'booked';
if ($appt['status'] !== $needed) {
    sendJson(409, ['error' => 'This appointment cannot be changed this way now.']);
}
if (!verifyOtp($pdo, (int) $appt['appointment_id'], $purpose, $code)) {
    sendJson(422, ['error' => 'The code is wrong, expired or already used.']);
}

$newStatus = $purpose === 'booking' ? 'booked' : 'cancelled';
$stmt = $pdo->prepare('UPDATE appointments SET status = ? WHERE appointment_id = ? AND status = ?');
$stmt->execute([$newStatus, $appt['appointment_id'], $needed]);
if ($stmt->rowCount() !== 1) {
    sendJson(409, ['error' => 'This appointment changed. Please reload the page.']);
}

if ($purpose === 'cancel') {
    sendMail($appt['email'], 'Appointment cancelled: ' . $appt['booking_reference'],
        '<p>Hello ' . e($appt['full_name']) . ', your appointment ' . e($appt['booking_reference'])
      . ' has been cancelled.</p>');
    sendJson(200, ['status' => 'cancelled']);
}

$file = __DIR__ . '/../config/mail.php';
$cfg  = is_file($file) ? require $file : [];
$base = rtrim($cfg['app_url'] ?? 'http://localhost:8080/dental-clinic/public', '/');
sendMail($appt['email'], 'Booking confirmed: ' . $appt['booking_reference'],
    '<p>Hello ' . e($appt['full_name']) . ', your booking is confirmed.</p>'
  . '<p><a href="' . e($base . '/appointment.php?token=' . $token) . '">Open your appointment page</a></p>');

sendJson(200, ['status' => 'booked', 'booking_url' => BASE_URL . '/appointment.php?token=' . $token]);