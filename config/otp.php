<?php
// Makes a 6-digit code, stores only its hash, returns the code to email.
function createOtp(PDO $pdo, int $appointmentId, string $purpose): string
{
    // Older unused codes for this booking stop working
    $pdo->prepare("UPDATE otp_codes SET used_at = NOW()
                   WHERE appointment_id = ? AND purpose = ? AND used_at IS NULL")
        ->execute([$appointmentId, $purpose]);

    $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

    $pdo->prepare("INSERT INTO otp_codes (appointment_id, purpose, code_hash, expires_at)
                   VALUES (?, ?, ?, NOW() + INTERVAL 10 MINUTE)")
        ->execute([$appointmentId, $purpose, password_hash($code, PASSWORD_DEFAULT)]);

    return $code;
}

// Returns true only if the code is right, not expired, not used, and under 3 tries.
function verifyOtp(PDO $pdo, int $appointmentId, string $purpose, string $code): bool
{
    $stmt = $pdo->prepare("SELECT otp_id, code_hash, attempts
                           FROM otp_codes
                           WHERE appointment_id = ? AND purpose = ?
                             AND used_at IS NULL AND expires_at > NOW()
                           ORDER BY otp_id DESC LIMIT 1");
    $stmt->execute([$appointmentId, $purpose]);
    $otp = $stmt->fetch();

    if (!$otp || $otp['attempts'] >= 3) {
        return false;
    }

    // Count the try first, so wrong guesses cannot be repeated for free
    $pdo->prepare("UPDATE otp_codes SET attempts = attempts + 1 WHERE otp_id = ?")
        ->execute([$otp['otp_id']]);

    if (!password_verify($code, $otp['code_hash'])) {
        return false;
    }

    $pdo->prepare("UPDATE otp_codes SET used_at = NOW() WHERE otp_id = ?")
        ->execute([$otp['otp_id']]);
    return true;
}