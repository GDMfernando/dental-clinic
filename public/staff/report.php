<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/report.php';
require_once __DIR__ . '/../../config/mailer.php';

requireLogin(['staff', 'admin']);

$dentists = $pdo->query('SELECT dentist_id, full_name FROM dentists ORDER BY full_name')
                ->fetchAll(PDO::FETCH_ASSOC);

$period    = $_POST['period'] ?? 'daily';
$date      = $_POST['date'] ?? date('Y-m-d');
$dentistId = (int) ($_POST['dentist_id'] ?? 0);
$action    = $_POST['action'] ?? '';
$message   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action !== '') {
    list($from, $to) = reportRange($period, $date);
    $rows  = getReportRows($pdo, $from, $to, $dentistId);
    $queueCounts = getQueueCounts($pdo, $from, $to);
    $title = ucfirst($period) . ' report: ' . date('d.m.Y', strtotime($from))
           . ' to ' . date('d.m.Y', strtotime($to));
$pdf = makeReportPdf($title, $rows, $queueCounts);
    $file  = 'report-' . $period . '-' . $from . '.pdf';

    if ($action === 'download') {
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $file . '"');
        echo $pdf;
        exit;
    }

    if ($action === 'email') {
        $stmt = $pdo->prepare('SELECT full_name, email FROM dentists WHERE dentist_id = ?');
        $stmt->execute([$dentistId]);
        $dentist = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$dentist || empty($dentist['email'])) {
            $message = 'Choose a dentist who has an email address.';
        } else {
            $ok = sendMail($dentist['email'], $title,
                '<p>Please find the report attached.</p>', $pdf, $file);
            $message = $ok ? 'Report emailed to ' . $dentist['full_name'] . '.'
                           : 'The email could not be sent.';
        }
    }
}


$pageTitle = 'Reports';
$activeNav = 'reports';

require VIEW_PATH . '/staff/report.php';