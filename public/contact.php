<?php
require_once __DIR__ . '/../config/app.php';

$clinic = [
    'name'    => 'Dental Clinic',
    'address' => '42 Galle Road, Colombo 03, Sri Lanka',
    'phone'   => '011 234 5678',
    'email'   => 'info@dentalclinic.example',
    'hours'   => [
        'Morning session' => '09:00 - 12:00',
        'Evening session' => '16:00 - 19:00',
    ],
];

$pageTitle = 'Contact Us';
$activeNav = 'contact';

require VIEW_PATH . '/patient/contact.php';