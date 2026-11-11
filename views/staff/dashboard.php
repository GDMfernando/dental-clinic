<?php
/**
 * Variables supplied by public/staff/index.php
 * @var string $fullName
 */
include VIEW_PATH . '/layouts/header.php';
?>
<main class="container-xxl px-4 py-5">

  <div class="mb-4">
    <h1 class="h2 fw-bold mb-1">Dashboard</h1>
    <p class="text-muted mb-0">Welcome, <?= htmlspecialchars($fullName) ?></p>
  </div>

  <div class="alert alert-info" role="alert">
    Sample figures. The dashboard is not connected to the database yet.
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