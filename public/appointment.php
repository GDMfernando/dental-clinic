<?php
require_once __DIR__ . '/../config/app.php';

// SAMPLE DATA for the UI. This will be replaced with a lookup of the
// booking by its unique link token when booking is connected.
$appointment = [
    'reference' => 'APT-0975321',
    'dentist'   => 'Dr. Name',
    'date'      => '12.10.2026',
    'time'      => '09:30',
    'status'    => 'Booked',
];
$queue = [
    'position'    => '03',
    'ahead'       => 2,
    'now_serving' => '01',
    'est_wait'    => '30 min',
];
$dentistStatus = 'Available';

$pageTitle = 'Appointment Details';
$simpleNav = true;   // the patient page shows only the "Appointment details" pill
require VIEW_PATH . '/patient/appointment.php';