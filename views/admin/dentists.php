<?php include VIEW_PATH . '/layouts/header.php'; ?>
<main class="container-xxl px-4 py-5">
  <h1>Admin Dashboard</h1>
  <p>Welcome, <?= htmlspecialchars($fullName) ?></p>

  <div class="d-flex flex-wrap gap-2">
    <a href="dentists.php" class="btn btn-primary">Dentists</a>
    <a href="../staff/availability.php" class="btn btn-primary">Availability</a>
    <a href="../staff/queue.php" class="btn btn-primary">Queue</a>
    <a href="add_user.php" class="btn btn-primary">Add user</a>
    <a href="../logout.php" class="btn btn-outline-secondary">Log out</a>
  </div>
</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>