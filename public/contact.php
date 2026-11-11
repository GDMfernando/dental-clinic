<?php
require_once __DIR__ . '/../config/app.php';

// PLACEHOLDER details: replace with the real clinic information.
$clinic = [
    'name'    => 'Dental Clinic',
    'address' => '[Clinic address]',
    'phone'   => '[Phone number]',
    'email'   => '[Clinic email]',
    'hours'   => [
        'Morning session' => '[e.g. 09:00 - 12:00]',
        'Evening session' => '[e.g. 16:00 - 19:00]',
    ],
];

$pageTitle = 'Contact Us';
$activeNav = 'contact';

require VIEW_PATH . '/patient/contact.php';