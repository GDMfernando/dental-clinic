# Dental Clinic Appointment and Queue System

## Requirements
XAMPP (PHP 8, MySQL, Apache), a browser.

## Setup
1. Copy the project to C:\xampp\htdocs\dental-clinic
2. In phpMyAdmin, create a database called dental_clinic and import database/schema.sql
3. Copy config/db.sample.php to config/db.php and enter your database details
4. Copy config/mail.sample.php to config/mail.php. Use 'log' for testing, 'smtp' for real email
5. Open http://localhost:8080/dental-clinic/public/

## Libraries (no package manager)
PHPMailer in lib/PHPMailer, FPDF in lib/fpdf