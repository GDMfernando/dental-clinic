<?php
require_once __DIR__ . '/../lib/fpdf/fpdf.php';

// Turns a period and a date into a start and end date
function reportRange(string $period, string $date): array
{
    if ($period === 'weekly') {
        $from = date('Y-m-d', strtotime('monday this week', strtotime($date)));
        return [$from, date('Y-m-d', strtotime($from . ' +6 days'))];
    }
    if ($period === 'monthly') {
        return [date('Y-m-01', strtotime($date)), date('Y-m-t', strtotime($date))];
    }
    return [$date, $date]; // daily
}

// Gets the appointments in a date range, optionally for one dentist
function getReportRows(PDO $pdo, string $from, string $to, int $dentistId): array
{
    $sql = "SELECT a.appointment_date, a.time_slot, a.booking_reference, a.status,
                   p.full_name AS patient, d.full_name AS dentist
            FROM appointments a
            JOIN patients p ON p.patient_id = a.patient_id
            JOIN dentists d ON d.dentist_id = a.dentist_id
            WHERE a.appointment_date BETWEEN ? AND ?";
    $params = [$from, $to];
    if ($dentistId > 0) {
        $sql .= ' AND a.dentist_id = ?';
        $params[] = $dentistId;
    }
    $sql .= ' ORDER BY a.appointment_date, d.full_name, a.time_slot';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Builds the PDF and returns it as a string
function makeReportPdf(string $title, array $rows, array $queueCounts = []): string
{
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 10, $title, 0, 1);

    // Summary: count appointments by status
    $counts = [];
    foreach ($rows as $r) {
        $counts[$r['status']] = ($counts[$r['status']] ?? 0) + 1;
    }
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 7, 'Total appointments: ' . count($rows), 0, 1);
    foreach ($counts as $status => $n) {
        $pdf->Cell(0, 6, ucfirst(str_replace('_', ' ', $status)) . ': ' . $n, 0, 1);
    }
    $pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(0, 7, 'Queue activity', 0, 1);
$pdf->SetFont('Arial', '', 10);
foreach ($queueCounts as $status => $n) {
    $pdf->Cell(0, 6, 'Queue ' . $status . ': ' . $n, 0, 1);
}
    $pdf->Ln(4);

    // Table header
    $pdf->SetFont('Arial', 'B', 10);
    $headers = ['Date' => 25, 'Time' => 18, 'Reference' => 30, 'Patient' => 50, 'Dentist' => 42, 'Status' => 25];
    foreach ($headers as $label => $w) {
        $pdf->Cell($w, 7, $label, 1);
    }
    $pdf->Ln();

    // Table rows
    $pdf->SetFont('Arial', '', 9);
    foreach ($rows as $r) {
        $pdf->Cell(25, 6, date('d.m.Y', strtotime($r['appointment_date'])), 1);
        $pdf->Cell(18, 6, substr($r['time_slot'], 0, 5), 1);
        $pdf->Cell(30, 6, $r['booking_reference'], 1);
        $pdf->Cell(50, 6, substr($r['patient'], 0, 30), 1);
        $pdf->Cell(42, 6, substr($r['dentist'], 0, 25), 1);
        $pdf->Cell(25, 6, $r['status'], 1);
        $pdf->Ln();
    }

    return $pdf->Output('S');
}

function getQueueCounts(PDO $pdo, string $from, string $to): array
{
    $stmt = $pdo->prepare(
        "SELECT qr.status, COUNT(*)
         FROM queue_records qr
         JOIN appointments a ON a.appointment_id = qr.appointment_id
         WHERE a.appointment_date BETWEEN ? AND ?
         GROUP BY qr.status"
    );
    $stmt->execute([$from, $to]);
    return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
}