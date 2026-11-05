<?php $pageTitle = $pageTitle ?? 'Dental Clinic'; $activeNav = $activeNav ?? ''; ?>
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
        <li class="nav-item"><a class="nav-link nav-pill <?= $activeNav === 'home' ? 'active' : '' ?>" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link nav-pill <?= $activeNav === 'book' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php">Book appointment</a></li>
        <li class="nav-item"><a class="nav-link nav-pill <?= $activeNav === 'contact' ? 'active' : '' ?>" href="#">Contact us</a></li>
      </ul>
    </div>
    <?php if (function_exists('isLoggedIn') && isLoggedIn()): ?>
  <a class="nav-link" href="<?= BASE_URL ?>/logout.php">Log out</a>
<?php endif; ?>
  </div>
</nav>