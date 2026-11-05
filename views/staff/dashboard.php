<?php include VIEW_PATH . '/layouts/header.php'; ?>
<main class="container-xxl px-4 py-5">
  <h1>Staff Dashboard</h1>
  <p>Welcome, <?= htmlspecialchars($fullName) ?></p>

  <a href="../logout.php" class="btn btn-outline-secondary">Log out</a>
</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>s