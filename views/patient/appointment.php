<?php
/**
 * Variables supplied by public/appointment.php (sample data)
 * @var array  $appointment
 * @var array  $queue
 * @var string $dentistStatus
 */
include VIEW_PATH . '/layouts/header.php';
?>
<main class="container-xxl px-4 py-5">

  <div class="mb-4">
    <h1 class="h2 fw-bold mb-1">Your appointment</h1>
    <p class="text-muted mb-0">Keep this page open to follow your place in the queue.</p>
  </div>

  <div class="alert alert-info" role="alert">
    Sample data. This page is not connected to the database yet.
  </div>

  <div class="row g-4">

    <div class="col-lg-6">
      <div class="clinic-card mb-3">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <div class="text-muted">Booking ref</div>
            <div class="h4 fw-bold mb-0"><?= htmlspecialchars($appointment['reference']) ?></div>
          </div>
          <span class="badge rounded-pill text-bg-info"><?= htmlspecialchars($appointment['status']) ?></span>
        </div>

        <dl class="mb-0">
          <div class="d-flex justify-content-between border-bottom py-2">
            <dt class="fw-normal">Dentist</dt>
            <dd class="fw-semibold mb-0"><?= htmlspecialchars($appointment['dentist']) ?></dd>
          </div>
          <div class="d-flex justify-content-between border-bottom py-2">
            <dt class="fw-normal">Date</dt>
            <dd class="fw-semibold mb-0"><?= htmlspecialchars($appointment['date']) ?></dd>
          </div>
          <div class="d-flex justify-content-between border-bottom py-2">
            <dt class="fw-normal">Time</dt>
            <dd class="fw-semibold mb-0"><?= htmlspecialchars($appointment['time']) ?></dd>
          </div>
          <div class="d-flex justify-content-between py-2">
            <dt class="fw-normal">Status</dt>
            <dd class="fw-semibold mb-0"><?= htmlspecialchars($appointment['status']) ?></dd>
          </div>
        </dl>
      </div>

      <div class="d-grid">
        <button type="button" class="btn btn-outline-danger" disabled>Cancel appointment</button>
      </div>
      <p class="text-center text-muted small mt-2 mb-0">
        An OTP will be sent to your email to confirm.
      </p>
    </div>

    <div class="col-lg-6">
      <div class="clinic-card text-center mb-3">
        <div class="text-muted text-uppercase small">Your queue position</div>
        <div class="display-3 fw-bold"><?= htmlspecialchars($queue['position']) ?></div>
        <div class="mb-3">patients ahead of you: <?= (int) $queue['ahead'] ?></div>

        <div class="row g-2">
          <div class="col-6">
            <div class="border rounded p-2">
              <div class="text-muted small">Now serving</div>
              <div class="h5 fw-bold mb-0"><?= htmlspecialchars($queue['now_serving']) ?></div>
            </div>
          </div>
          <div class="col-6">
            <div class="border rounded p-2">
              <div class="text-muted small">Est. wait</div>
              <div class="h5 fw-bold mb-0"><?= htmlspecialchars($queue['est_wait']) ?></div>
            </div>
          </div>
        </div>
      </div>

      <div class="clinic-card d-flex justify-content-between align-items-center">
        <span><i class="bi bi-circle-fill text-success me-2 small"></i>Dentist status</span>
        <span class="badge rounded-pill text-bg-success"><?= htmlspecialchars($dentistStatus) ?></span>
      </div>

      <p class="text-center text-muted small mt-2 mb-0">
        Updates automatically every few seconds
      </p>
    </div>

  </div>

</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>