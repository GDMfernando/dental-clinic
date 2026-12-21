<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

requireLogin(['staff', 'admin']);

$stmt = $pdo->query(
    "SELECT d.full_name AS dentist, a.time_slot, p.full_name AS patient, a.status
     FROM appointments a
     JOIN patients p ON p.patient_id = a.patient_id
     JOIN dentists d ON d.dentist_id = a.dentist_id
     WHERE a.appointment_date = CURDATE()
     ORDER BY d.full_name, a.time_slot"
);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Daily report: <?= date('d.m.Y') ?></h1>
<button onclick="window.print()">Print / Save as PDF</button>
<table border="1" cellpadding="6">
    <tr><th>Dentist</th><th>Time</th><th>Patient</th><th>Status</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
        <td><?= htmlspecialchars($r['dentist']) ?></td>
        <td><?= substr($r['time_slot'], 0, 5) ?></td>
        <td><?= htmlspecialchars($r['patient']) ?></td>
        <td><?= htmlspecialchars($r['status']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>