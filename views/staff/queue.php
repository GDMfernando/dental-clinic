<?php
/**
 * Variables supplied by public/staff/queue.php (sample data)
 * @var string $dentistName
 * @var string $dentistStatus
 * @var array  $nowServing
 * @var array  $queue
 */
$statusLabels = [
    'in_consultation' => ['In consultation', 'text-bg-primary'],
    'checked_in'      => ['Checked in',      'text-bg-success'],
    'booked'          => ['Booked',          'text-bg-secondary'],
];
include VIEW_PATH . '/layouts/header.php';
?>
<main class="container-xxl px-4 py-5">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h1 class="h2 fw-bold mb-0">Queue management</h1>
      <p class="text-muted mb-0"><?= htmlspecialchars($dentistName) ?></p>
    </div>
    <a href="<?= $_SESSION['role'] === 'admin' ? '../admin/index.php' : 'index.php' ?>"
       class="btn btn-outline-secondary">Dashboard</a>
  </div>

  <div class="alert alert-info" role="alert">
    Sample data. The queue actions are not connected to the database yet.
  </div>

  <div class="d-flex flex-wrap gap-2 mb-4">
    <span class="fw-semibold align-self-center me-2">Dentist status</span>
    <button type="button" class="btn btn-sm <?= $dentistStatus === 'arrived' ? 'btn-success' : 'btn-outline-secondary' ?>" disabled>Arrived</button>
    <button type="button" class="btn btn-sm <?= $dentistStatus === 'delayed' ? 'btn-warning' : 'btn-outline-secondary' ?>" disabled>Delayed</button>
    <button type="button" class="btn btn-sm <?= $dentistStatus === 'not_available' ? 'btn-danger' : 'btn-outline-secondary' ?>" disabled>Not available</button>
  </div>

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="clinic-card">
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead>
              <tr>
                <th>No</th>
                <th>Patient</th>
                <th>Time</th>
                <th>Check in</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($queue as $row): ?>
                <?php [$label, $class] = $statusLabels[$row['status']] ?? ['Unknown', 'text-bg-light']; ?>
                <tr>
                  <td class="fw-bold"><?= htmlspecialchars($row['no']) ?></td>
                  <td><?= htmlspecialchars($row['patient']) ?></td>
                  <td><?= htmlspecialchars($row['time']) ?></td>
                  <td><?= htmlspecialchars($row['checkin']) ?></td>
                  <td><span class="badge <?= $class ?>"><?= $label ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="clinic-card text-center mb-3">
        <div class="text-muted text-uppercase small">Now serving</div>
        <div class="display-4 fw-bold"><?= htmlspecialchars($nowServing['no']) ?></div>
        <div><?= htmlspecialchars($nowServing['patient']) ?></div>
      </div>
      <div class="d-grid gap-2">
        <button type="button" class="btn btn-primary" disabled>Call next</button>
        <button type="button" class="btn btn-outline-primary" disabled>Check in selected</button>
      </div>
    </div>
  </div>

</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>