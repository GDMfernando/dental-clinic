<?php
/**
 * Variables supplied by public/admin/index.php
 * @var string $fullName
 */
include VIEW_PATH . '/layouts/header.php';
?>
<main class="container-xxl px-4 py-5">

  <div class="mb-4">
    <h1 class="h2 fw-bold mb-1">Admin dashboard</h1>
    <p class="text-muted mb-0">Welcome, <?= htmlspecialchars($fullName) ?></p>
  </div>

  <div class="alert alert-info" role="alert">
    Sample figures. The summary cards are not connected to the database yet.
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
        <div class="text-muted small text-uppercase">Dentists</div>
        <div class="display-6 fw-bold">1</div>
      </div>
    </div>
    <div class="col-sm-6 col-lg-3">
      <div class="clinic-card text-center h-100">
        <div class="text-muted small text-uppercase">Staff accounts</div>
        <div class="display-6 fw-bold">2</div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-md-6 col-lg-3">
      <div class="clinic-card h-100">
        <h2 class="h5 fw-bold">Dentists</h2>
        <p class="text-muted">Add, edit or remove dentist records.</p>
        <a href="dentists.php" class="btn btn-primary">Manage dentists</a>
      </div>
    </div>
    <div class="col-md-6 col-lg-3">
      <div class="clinic-card h-100">
        <h2 class="h5 fw-bold">Availability</h2>
        <p class="text-muted">Set the dates, sessions and time slots.</p>
        <a href="../staff/availability.php" class="btn btn-primary">Open availability</a>
      </div>
    </div>
    <div class="col-md-6 col-lg-3">
      <div class="clinic-card h-100">
        <h2 class="h5 fw-bold">Queue</h2>
        <p class="text-muted">See who is waiting and who is being served.</p>
        <a href="../staff/queue.php" class="btn btn-primary">Open queue</a>
      </div>
    </div>
    <div class="col-md-6 col-lg-3">
      <div class="clinic-card h-100">
        <h2 class="h5 fw-bold">Users</h2>
        <p class="text-muted">Create staff and admin accounts.</p>
        <a href="add_user.php" class="btn btn-primary">Add user</a>
      </div>
    </div>
  </div>

</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>