<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/slots.php';
require_once __DIR__ . '/../config/api.php';
require_once __DIR__ . '/../config/mailer.php';
require_once __DIR__ . '/../config/otp.php';
require_once __DIR__ . '/../config/auth.php';

// Only POST is allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJson(405, ['error' => 'Use POST.']);
}

// Read the JSON body
$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    sendJson(400, ['error' => 'Send the details as JSON.']);
}

$dentistId = (int) ($input['dentist_id'] ?? 0);
$title = trim($input['title'] ?? '');
$date      = trim($input['date'] ?? '');
$session   = trim($input['session'] ?? '');
$timeSlot  = trim($input['time_slot'] ?? '');
$name      = trim($input['name'] ?? '');
$phone     = trim($input['phone'] ?? '');
$email     = trim($input['email'] ?? '');
$nic       = trim($input['nic'] ?? '');

// Walk-in: 
$isWalkin = isLoggedIn() && in_array($_SESSION['role'], ['staff', 'admin'], true);

// 1. Validate the input (400), with the same rules as the form
if ($dentistId <= 0) {
    sendJson(400, ['error' => 'dentist_id is required.']);
}
$d = DateTime::createFromFormat('Y-m-d', $date);
if (!$d || $d->format('Y-m-d') !== $date || $date < date('Y-m-d')) {
    sendJson(400, ['error' => 'date must be YYYY-MM-DD, today or later.']);
}
if ($session !== 'morning' && $session !== 'evening') {
    sendJson(400, ['error' => 'session must be morning or evening.']);
}
// Walk-in with no slot chosen: take the next free slot in this session
if ($isWalkin && $timeSlot === '') {
    $free = getFreeSlots($pdo, $date, $dentistId);
    $timeSlot = $free[$session][0] ?? '';
    if ($timeSlot === '') {
        sendJson(409, ['error' => 'No free slot in this session. Please book another date.']);
    }
}
if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $timeSlot)) {
    sendJson(400, ['error' => 'time_slot must be HH:MM.']);
}
if (!preg_match("/^[A-Za-z .'\-]{2,80}$/", $name)) {
    sendJson(400, ['error' => 'Enter a valid full name.']);
}
if ($title !== '' && !in_array($title, ['Mr', 'Mrs', 'Ms', 'Miss', 'Dr', 'Master', 'Baby'], true)) {
    sendJson(400, ['error' => 'Choose a valid title.']);
}
if (!preg_match('/^07\d{8}$/', $phone)) {
    sendJson(400, ['error' => 'Enter a valid mobile number.']);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
    sendJson(400, ['error' => 'Enter a valid email address.']);
}
if ($nic !== '' && !preg_match('/^(\d{9}[VvXx]|\d{12})$/', $nic)) {
    sendJson(400, ['error' => 'Enter a valid NIC.']);
}

// 2. The dentist must exist and be active (404)
$stmt = $pdo->prepare('SELECT dentist_id FROM dentists WHERE dentist_id = ? AND is_active = 1');
$stmt->execute([$dentistId]);
if (!$stmt->fetch()) {
    sendJson(404, ['error' => 'Dentist not found.']);
}

// Remove unconfirmed bookings older than 15 minutes
$pdo->exec("DELETE FROM appointments
            WHERE status = 'pending_verification'
              AND created_at < (NOW() - INTERVAL 15 MINUTE)");

$stmt = $pdo->prepare(
    "SELECT COUNT(*) FROM appointments a
     JOIN patients p ON p.patient_id = a.patient_id
     WHERE p.email = ? AND a.appointment_date >= CURDATE()
       AND a.status IN ('pending_verification','booked','checked_in')"
);
$stmt->execute([$email]);
if ((int) $stmt->fetchColumn() >= 2) {
    sendJson(429, ['error' => 'This email already has 2 upcoming bookings.']);
}

// 3. The chosen time must still be free (409)
$free = getFreeSlots($pdo, $date, $dentistId);
if (!in_array($timeSlot, $free[$session] ?? [], true)) {
    sendJson(409, ['error' => 'That time was just taken. Please choose another.']);
}

// 4. Save the patient and the appointment together (201)
try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        'INSERT INTO patients (title, full_name, phone, email, nic) VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([$title !== '' ? $title : null, $name, $phone, $email, $nic !== '' ? $nic : null]);
    $patientId = (int) $pdo->lastInsertId();

    // Booking reference: APT- and 7 random digits, try again if it already exists
    $check = $pdo->prepare('SELECT 1 FROM appointments WHERE booking_reference = ?');
    do {
        $reference = 'APT-' . str_pad((string) random_int(0, 9999999), 7, '0', STR_PAD_LEFT);
        $check->execute([$reference]);
    } while ($check->fetch());

    // Generate a secure token for the patient's appointment link
    $bookingToken = bin2hex(random_bytes(32));

      $stmt = $pdo->prepare(
        'INSERT INTO appointments
     (booking_reference, booking_token, patient_id, dentist_id, appointment_date, time_slot, status, booked_by)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $reference,
        $bookingToken,
        $patientId,
        $dentistId,
        $date,
        $timeSlot,
        $isWalkin ? 'booked' : 'pending_verification',
        $isWalkin ? (int) $_SESSION['user_id'] : null
    ]);
    $appointmentId = (int) $pdo->lastInsertId();
        if (!$isWalkin) {
        $code = createOtp($pdo, $appointmentId, 'booking');
    }
    $pdo->commit();

    if (!$isWalkin) {
        sendMail(
            $email,
            'Your verification code',
            '<p>Hello ' . e($name) . ', your code is <b>' . $code . '</b>. It expires in 10 minutes.</p>'
        );
    }

    sendJson(201, [
        'reference'    => $reference,
        'date'         => $date,
        'time_slot'    => $timeSlot,
        'status'       => $isWalkin ? 'booked' : 'pending_verification',
        'verify_token' => $isWalkin ? null : $bookingToken
    ]);
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // 23000 here is the uq_slot constraint: someone saved this slot first
    if ($e->getCode() === '23000') {
        sendJson(409, ['error' => 'That time was just taken. Please choose another.']);
    }

    error_log($e->getMessage());
    sendJson(500, ['error' => 'Could not save the booking. Please try again.']);
}
