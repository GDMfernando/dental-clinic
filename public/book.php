<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';

// Active dentist for the booking page
$dentist = $pdo->query(
    'SELECT dentist_id, full_name FROM dentists
     WHERE is_active = 1 ORDER BY dentist_id LIMIT 1'
)->fetch(PDO::FETCH_ASSOC);
$dentistId = $dentist ? (int) $dentist['dentist_id'] : 0;

require VIEW_PATH . '/patient/book.php';