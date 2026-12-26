<?php

/**
 * Variables supplied by public/staff/appointments.php 
 * @var array $appointments
 */
include VIEW_PATH . '/layouts/header.php';
?>
<main class="container-xxl px-4 py-5">

  <div class="mb-4">
    <h1 class="h2 fw-bold mb-1">Appointments</h1>
    <p class="text-muted mb-0">All booked appointments.</p>
  </div>

  <form method="GET"
    action="<?= BASE_URL ?>/staff/appointments.php"
    class="clinic-card mb-4">

    <div class="row g-3 align-items-end">

      <!-- Dentist filter -->
      <div class="col-md-3">
        <label for="dentist_id" class="form-label">Dentist</label>
        <select name="dentist_id" id="dentist_id" class="form-select">
          <option value="">All dentists</option>
          <?php foreach ($dentists as $dn): ?>
            <option value="<?= (int) $dn['dentist_id'] ?>"
              <?= ($_GET['dentist_id'] ?? '') == $dn['dentist_id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($dn['full_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Date filter -->
      <div class="col-md-3">
        <label for="date" class="form-label">Appointment date</label>
        <input type="date" name="date" id="date" class="form-control"
          value="<?= htmlspecialchars($_GET['date'] ?? '') ?>">
      </div>

      <!-- Status filter -->
      <div class="col-md-2">
        <label for="status" class="form-label">Status</label>
        <select name="status" id="status" class="form-select">
          <option value="">All</option>
          <?php foreach (['pending_verification' => 'Pending', 'booked' => 'Booked', 'checked_in' => 'Checked in', 'in_consultation' => 'In consultation', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $val => $label): ?>
            <option value="<?= $val ?>" <?= ($_GET['status'] ?? '') === $val ? 'selected' : '' ?>>
              <?= $label ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Session filter -->
      <div class="col-md-2">
        <label for="session" class="form-label">Session</label>
        <select name="session" id="session" class="form-select">
          <option value="">All</option>
          <option value="morning" <?= ($_GET['session'] ?? '') === 'morning' ? 'selected' : '' ?>>Morning</option>
          <option value="evening" <?= ($_GET['session'] ?? '') === 'evening' ? 'selected' : '' ?>>Evening</option>
        </select>
      </div>

      <!-- Apply filters -->
      <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100">
          <i class="bi bi-funnel"></i> Apply filters
        </button>
      </div>

    </div>
  </form>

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
            <th>Action</th>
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
            } elseif ($row['status'] == 'in_consultation') {
              $label = 'In consultation';
              $class = 'text-bg-primary';
            } elseif ($row['status'] == 'pending_verification') {
              $label = 'Pending';
              $class = 'text-bg-warning';
            } elseif ($row['status'] == 'no_show') {
              $label = 'No show';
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
              <td>
                <?php if ($row['status'] == 'booked'): ?>
                  <form method="post" action="<?= BASE_URL ?>/staff/appointments.php"
                    onsubmit="return confirm('Cancel this booking?');">
                    <input type="hidden" name="ref" value="<?= htmlspecialchars($row['ref']) ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php render_pagination($pg); ?>

</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>