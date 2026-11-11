<?php
/**
 * Variables supplied by public/staff/appointments.php (sample data)
 * @var array $appointments
 */
include VIEW_PATH . '/layouts/header.php';
?>
<main class="container-xxl px-4 py-5">

  <div class="mb-4">
    <h1 class="h2 fw-bold mb-1">Appointments</h1>
    <p class="text-muted mb-0">All booked appointments.</p>
  </div>

  <div class="alert alert-info" role="alert">
    Sample data. This page is not connected to the database yet.
  </div>

  <div class="clinic-card p-0 overflow-hidden">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>Booking ref</th>
            <th>Patient</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($appointments as $row): ?>
            <?php
            if ($row['status'] == 'booked') {
                $label = 'Booked';
                $class = 'text-bg-secondary';
            } elseif ($row['status'] == 'checked_in') {
                $label = 'Checked in';
                $class = 'text-bg-success';
            } elseif ($row['status'] == 'completed') {
                $label = 'Completed';
                $class = 'text-bg-dark';
            } elseif ($row['status'] == 'cancelled') {
                $label = 'Cancelled';
                $class = 'text-bg-danger';
            } else {
                $label = 'Unknown';
                $class = 'text-bg-light';
            }
            ?>
            <tr>
              <td class="fw-bold"><?= htmlspecialchars($row['ref']) ?></td>
              <td><?= htmlspecialchars($row['patient']) ?></td>
              <td><?= htmlspecialchars($row['date']) ?></td>
              <td><?= htmlspecialchars($row['time']) ?></td>
              <td><span class="badge rounded-pill <?= $class ?>"><?= $label ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>