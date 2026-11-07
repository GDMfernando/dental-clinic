<?php
// Loads the session helpers on every page, so the nav knows who is logged in
require_once __DIR__ . '/../../config/auth.php';

$pageTitle = $pageTitle ?? 'Dental Clinic';
$activeNav = $activeNav ?? '';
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
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?= BASE_URL ?>/index.php">
      <img src="<?= BASE_URL ?>/assets/img/dental-clinic-logo.svg" height="48" alt="">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="mainNav">
      <ul class="navbar-nav gap-1">
        <li class="nav-item">
          <a class="nav-link nav-pill <?= $activeNav === 'book' ? 'active' : '' ?>"
             href="<?= BASE_URL ?>/index.php">Book appointment</a>
        </li>

        <?php if (isLoggedIn()): ?>
          <li class="nav-item">
            <a class="nav-link nav-pill <?= $activeNav === 'dashboard' ? 'active' : '' ?>"
               href="<?= BASE_URL ?>/<?= $_SESSION['role'] === 'admin' ? 'admin' : 'staff' ?>/index.php">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link nav-pill" href="<?= BASE_URL ?>/logout.php">Log out</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link nav-pill <?= $activeNav === 'login' ? 'active' : '' ?>"
               href="<?= BASE_URL ?>/login.php">Staff login</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>