<?php
return [
    'transport'  => 'log',   // 'log' = write to storage/mail.log, 'smtp' = really send
    'host'       => 'sandbox.smtp.mailtrap.io',
    'port'       => 2525,
    'username'   => 'your_username',
    'password'   => 'your_password',
    'from_email' => 'clinic@example.com',
    'from_name'  => 'Dental Clinic',
    'app_url'    => 'http://localhost:8080/dental-clinic/public',
];