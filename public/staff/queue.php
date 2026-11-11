<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

// Staff and admin can open the queue page
requireLogin(['staff', 'admin']);

// SAMPLE DATA for the UI. This will be replaced with a query on
// appointments and queue_records when the queue feature is built.
$dentistName   = 'Dr. Dentist Name';
$queueDate     = 'Mon, 12 Oct 2026';
$session       = 'Evening';
$dentistStatus = 'arrived';   // arrived | delayed | not_available
$nowServing    = ['no' => '023', 'patient' => 'Patient A'];
$queue = [
    ['no' => '023', 'patient' => 'Patient A', 'time' => '09:00', 'checkin' => '08:52', 'status' => 'in_consultation'],
    ['no' => '024', 'patient' => 'Patient B', 'time' => '09:15', 'checkin' => '09:05', 'status' => 'checked_in'],
    ['no' => '025', 'patient' => 'Patient C', 'time' => '09:30', 'checkin' => '-',     'status' => 'booked'],
    ['no' => '026', 'patient' => 'Patient D', 'time' => '09:45', 'checkin' => '-',     'status' => 'booked'],
];

// Counters for the summary card
$counts = ['waiting' => 0, 'booked' => 0, 'done' => 0];
foreach ($queue as $row) {
    if ($row['status'] === 'checked_in') { $counts['waiting']++; }
    if ($row['status'] === 'booked')     { $counts['booked']++; }
    if ($row['status'] === 'completed')  { $counts['done']++; }
}

$pageTitle = 'Queue Management';
require VIEW_PATH . '/staff/queue.php';