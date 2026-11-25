<?php
/**
 * Variables supplied by public/admin/index.php
 * @var string $fullName
 */

// Greeting depends on the time of day
$hour = date('H');
if ($hour < 12) {
    $greeting = 'Good morning';
} elseif ($hour < 17) {
    $greeting = 'Good afternoon';
} else {
    $greeting = 'Good evening';
}

$todayTotal = 4;
$todayDone  = 1;
$percentDone = ($todayDone / $todayTotal) * 100;
$nowServing = '023';
$nextPatients = [
    ['no' => '024', 'name' => 'Patient B', 'time' => '09:15'],
    ['no' => '025', 'name' => 'Patient C', 'time' => '09:30'],
    ['no' => '026', 'name' => 'Patient D', 'time' => '09:45'],
];

include VIEW_PATH . '/layouts/header.php';
?>
<main class="container-xxl px-4 py-5">

  <!-- Greeting banner -->
  <div class="rounded-4 text-white p-4 p-md-5 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3"
       style="background: linear-gradient(135deg, #0A5D65, #0E7C86);">
    <div>
      <p class="mb-1 opacity-75"><?= date('l, d F Y') ?></p>
      <h1 class="h2 fw-bold mb-1"><?= $greeting ?>, <?= htmlspecialchars($fullName) ?></h1>
      <p class="mb-0 opacity-75">Here is how the clinic is doing today.</p>
    </div>
    <a href="<?= BASE_URL ?>/index.php" class="btn btn-light d-inline-flex align-items-center gap-2">
      <i class="bi bi-plus-lg"></i> Add appointment
    </a>
  </div>

  <!-- Stat cards -->
  <div class="row g-4 mb-4">

    <div class="col-sm-6 col-lg-3">
      <div class="clinic-card d-flex align-items-center gap-3 h-100">
        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
             style="width:56px; height:56px; background:#E3F1F2; color:#0E7C86;">
          <i class="bi bi-calendar-check fs-4"></i>
        </div>
        <div>
          <div class="text-muted small text-uppercase">Today's appointments</div>
          <div class="h2 fw-bold mb-0"><?= $todayTotal ?></div>
        </div>
      </div>
    </div>

    <div class="col-sm-6 col-lg-3">
      <div class="clinic-card d-flex align-items-center gap-3 h-100">
        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
             style="width:56px; height:56px; background:#FDEBDD; color:#E07B39;">
          <i class="bi bi-hourglass-split fs-4"></i>
        </div>
        <div>
          <div class="text-muted small text-uppercase">Waiting</div>
          <div class="h2 fw-bold mb-0">1</div>
        </div>
      </div>
    </div>

    <div class="col-sm-6 col-lg-3">
      <div class="clinic-card d-flex align-items-center gap-3 h-100">
        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
             style="width:56px; height:56px; background:#E3F1F2; color:#0E7C86;">
          <i class="bi bi-person-badge fs-4"></i>
        </div>
        <div>
          <div class="text-muted small text-uppercase">Dentists</div>
          <div class="h2 fw-bold mb-0">1</div>
        </div>
      </div>
    </div>

    <div class="col-sm-6 col-lg-3">
      <div class="clinic-card d-flex align-items-center gap-3 h-100">
        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
             style="width:56px; height:56px; background:#FDEBDD; color:#E07B39;">
          <i class="bi bi-people fs-4"></i>
        </div>
        <div>
          <div class="text-muted small text-uppercase">Staff accounts</div>
          <div class="h2 fw-bold mb-0">2</div>
        </div>
      </div>
    </div>

  </div>

  <!-- Queue and progress panels -->
  <div class="row g-4 mb-4">

    <div class="col-lg-7">
      <div class="clinic-card h-100">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h2 class="h5 fw-bold mb-0">Today's queue</h2>
          <a href="<?= BASE_URL ?>/staff/queue.php" class="small">Open queue</a>
        </div>

        <div class="d-flex align-items-center gap-4 mb-3">
          <div class="text-center">
            <div class="text-muted small text-uppercase">Now serving</div>
            <div class="display-4 fw-bold" style="color:#0E7C86;"><?= $nowServing ?></div>
          </div>
          <div class="flex-grow-1">
            <?php foreach ($nextPatients as $p): ?>
              <div class="d-flex justify-content-between border-bottom py-2">
                <span><strong><?= htmlspecialchars($p['no']) ?></strong> <?= htmlspecialchars($p['name']) ?></span>
                <span class="text-muted"><?= htmlspecialchars($p['time']) ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="clinic-card h-100">
        <h2 class="h5 fw-bold mb-3">Today's progress</h2>
        <p class="text-muted mb-2"><?= $todayDone ?> of <?= $todayTotal ?> appointments done</p>
        <div class="progress mb-3" style="height: 14px;">
          <div class="progress-bar" style="width: <?= $percentDone ?>%; background:#0E7C86;"></div>
        </div>
        <p class="small text-muted mb-0">Dentist status: <span class="badge text-bg-success">Available</span></p>
      </div>
    </div>

  </div>

  <!-- Quick actions -->
  <h2 class="h5 fw-bold mb-3">Quick actions</h2>
  <div class="row g-4">

    <div class="col-6 col-lg-3">
      <a href="<?= BASE_URL ?>/admin/dentists.php" class="clinic-card d-block text-center text-decoration-none h-100">
        <i class="bi bi-person-badge fs-1" style="color:#0E7C86;"></i>
        <div class="fw-semibold mt-2">Dentists</div>
        <div class="text-muted small">Records and availability</div>
      </a>
    </div>

    <div class="col-6 col-lg-3">
      <a href="<?= BASE_URL ?>/admin/users.php" class="clinic-card d-block text-center text-decoration-none h-100">
        <i class="bi bi-people fs-1" style="color:#0E7C86;"></i>
        <div class="fw-semibold mt-2">Users</div>
        <div class="text-muted small">Staff and admin accounts</div>
      </a>
    </div>

    <div class="col-6 col-lg-3">
      <a href="<?= BASE_URL ?>/staff/queue.php" class="clinic-card d-block text-center text-decoration-none h-100">
        <i class="bi bi-list-ol fs-1" style="color:#0E7C86;"></i>
        <div class="fw-semibold mt-2">Queue</div>
        <div class="text-muted small">Check-in and call next</div>
      </a>
    </div>

    <div class="col-6 col-lg-3">
      <a href="<?= BASE_URL ?>/staff/appointments.php" class="clinic-card d-block text-center text-decoration-none h-100">
        <i class="bi bi-calendar-week fs-1" style="color:#0E7C86;"></i>
        <div class="fw-semibold mt-2">Appointments</div>
        <div class="text-muted small">All bookings</div>
      </a>
    </div>

  </div>

</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>