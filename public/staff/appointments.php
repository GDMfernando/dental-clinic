<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

// Staff and admin can open the appointments page
requireLogin(['staff', 'admin']);

// SAMPLE DATA for the UI. This will be replaced with a query on the
// appointments and patients tables when booking is connected.
$appointments = [
    ['ref' => 'APT-0975321', 'patient' => 'Patient A', 'date' => '12.10.2026', 'time' => '09:00', 'status' => 'completed'],
    ['ref' => 'APT-0975322', 'patient' => 'Patient B', 'date' => '12.10.2026', 'time' => '09:15', 'status' => 'checked_in'],
    ['ref' => 'APT-0975323', 'patient' => 'Patient C', 'date' => '12.10.2026', 'time' => '09:30', 'status' => 'booked'],
    ['ref' => 'APT-0975324', 'patient' => 'Patient D', 'date' => '12.10.2026', 'time' => '09:45', 'status' => 'cancelled'],
];

$pageTitle = 'Appointments';
$activeNav = 'appointments';

require VIEW_PATH . '/staff/appointments.php';