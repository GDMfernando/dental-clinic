<?php include VIEW_PATH . '/layouts/header.php'; ?>
<main class="container-xxl px-4 py-5">
  <h1>Admin Dashboard</h1>
  <p>Welcome, <?= htmlspecialchars($fullName) ?></p>

  <a href="<?= BASE_URL ?>/admin/add_user.php" class="btn btn-primary">Add user</a>
  <a href="dentists.php" class="btn btn-primary">Dentists</a>
  <a href="../staff/availability.php" class="btn btn-primary">Availability</a>
  <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-secondary">Log out</a>
</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>