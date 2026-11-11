<?php

/**
 * Variables supplied by public/staff/index.php
 * @var string $fullName
 */
include VIEW_PATH . '/layouts/header.php';
?>
<main class="container-xxl px-4 py-5">
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">

    <div >
      <h1 class="h2 fw-bold mb-1">Dashboard</h1>
      <p class="text-muted mb-0">Welcome, <?= htmlspecialchars($fullName) ?></p>
    </div>

    <div>
      <a href="<?= BASE_URL ?>/index.php" class="btn btn-primary d-inline-flex align-items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">
          <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2Z" />
        </svg>
        Add appointment
      </a>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-sm-6 col-lg-3">
      <div class="clinic-card text-center h-100">
        <div class="text-muted small text-uppercase">Today's appointments</div>
        <div class="display-6 fw-bold">4</div>
      </div>
    </div>
    <div class="col-sm-6 col-lg-3">
      <div class="clinic-card text-center h-100">
        <div class="text-muted small text-uppercase">Waiting</div>
        <div class="display-6 fw-bold">1</div>
      </div>
    </div>
    <div class="col-sm-6 col-lg-3">
      <div class="clinic-card text-center h-100">
        <div class="text-muted small text-uppercase">Now serving</div>
        <div class="display-6 fw-bold">023</div>
      </div>
    </div>
    <div class="col-sm-6 col-lg-3">
      <div class="clinic-card text-center h-100">
        <div class="text-muted small text-uppercase">Dentist status</div>
        <span class="badge text-bg-success fs-6 mt-2">Arrived</span>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-md-6">
      <div class="clinic-card h-100">
        <h2 class="h5 fw-bold">Queue</h2>
        <p class="text-muted">See who is waiting and who is being served.</p>
        <a href="queue.php" class="btn btn-primary">Open queue</a>
      </div>
    </div>
    <div class="col-md-6">
      <div class="clinic-card h-100">
        <h2 class="h5 fw-bold">Availability</h2>
        <p class="text-muted">View the dentist's dates, sessions and time slots.</p>
        <a href="availability.php" class="btn btn-primary">Open availability</a>
      </div>
    </div>
  </div>

</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>