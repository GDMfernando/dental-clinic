<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/slots.php';

$pageTitle = 'Dental Clinic';
$activeNav = 'home';
$date = $_GET['date'] ?? '';

$error = '';
$slotsBySession = [];
$dateValid = false;

if ($date !== '') {
    if (date('Y-m-d', strtotime($date)) !== $date) {
        $error = 'Please choose a valid date.';
    } elseif ($date < date('Y-m-d')) {
        $error = 'Please choose today or a future date.';
    } else {
        $dateValid = true;
    }
}

if ($dateValid) {
    $slotsBySession = getFreeSlots($pdo, $date);
}

require VIEW_PATH . '/patient/home.php';
