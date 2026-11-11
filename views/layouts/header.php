<?php
// Loads the session helpers on every page, so the menu knows who is logged in
require_once __DIR__ . '/../../config/auth.php';

if (!isset($pageTitle)) {
  $pageTitle = 'Dental Clinic';
}
if (!isset($simpleNav)) {
  $simpleNav = false;   // true on the patient appointment page
}

// Returns 'active' when the current page file is in the list
function navActive($files)
{
  $current = basename($_SERVER['SCRIPT_NAME']);
  if (in_array($current, $files)) {
    return 'active';
  }
  return '';
}

// Home link for logged-in users depends on the role
if (isLoggedIn()) {
  if ($_SESSION['role'] == 'admin') {
    $homeLink = BASE_URL . '/admin/index.php';
  } else {
    $homeLink = BASE_URL . '/staff/index.php';
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="<?= BASE_URL ?>/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/assets/css/custom.css" rel="stylesheet">
</head>

<body>
  <nav class="navbar navbar-expand-md bg-white border-bottom clinic-nav">
    <div class="container-xxl px-4">
      <a class="navbar-brand d-flex align-items-center gap-2" href="<?= BASE_URL ?>/home.php">
        <img src="<?= BASE_URL ?>/assets/img/dental-clinic-logo.svg" height="48" alt="">
      </a>

      <?php if ($simpleNav): ?>

        <span class="nav-link nav-pill active">Appointment details</span>

      <?php else: ?>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="mainNav">
          <ul class="navbar-nav gap-1 align-items-md-center">

            <?php if (isLoggedIn()): ?>

              <li class="nav-item">
                <a class="nav-link nav-pill <?= navActive(['index.php']) ?>" href="<?= $homeLink ?>">Dashboard</a>
              </li>
              <li class="nav-item">
                <a class="nav-link nav-pill <?= navActive(['appointments.php']) ?>" href="<?= BASE_URL ?>/staff/appointments.php">Appointments</a>
              </li>
              <li class="nav-item">
                <a class="nav-link nav-pill <?= navActive(['queue.php']) ?>" href="<?= BASE_URL ?>/staff/queue.php">Queue</a>
              </li>

              <?php if ($_SESSION['role'] == 'admin'): ?>

                <li class="nav-item">
                  <a class="nav-link nav-pill <?= navActive(['dentists.php', 'dentist_form.php']) ?>" href="<?= BASE_URL ?>/admin/dentists.php">Dentists</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link nav-pill <?= navActive(['availability.php', 'availability_form.php']) ?>" href="<?= BASE_URL ?>/staff/availability.php">Availability</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link nav-pill <?php if ($activeNav == 'users') {
                                                echo 'active';
                                              } ?>" href="<?= BASE_URL ?>/admin/users.php">Users</a>
                </li>

              <?php else: ?>

                <li class="nav-item">
                  <a class="nav-link nav-pill <?= navActive(['availability.php', 'availability_form.php']) ?>" href="<?= BASE_URL ?>/staff/availability.php">Dentist</a>
                </li>

              <?php endif; ?>

              <li class="nav-item ms-md-2">
                <a class="btn btn-primary" href="<?= BASE_URL ?>/logout.php">Logout</a>
              </li>

            <?php else: ?>

              <li class="nav-item">
                <a class="nav-link nav-pill <?= navActive(['home.php']) ?>" href="<?= BASE_URL ?>/home.php">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link nav-pill <?= navActive(['index.php']) ?>" href="<?= BASE_URL ?>/index.php">Book appointment</a>
              </li>
              <li class="nav-item">
                <a class="nav-link nav-pill <?= navActive(['contact.php']) ?>" href="<?= BASE_URL ?>/contact.php">Contact us</a>
              </li>


            <?php endif; ?>

          </ul>
        </div>

      <?php endif; ?>
    </div>
  </nav>