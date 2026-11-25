<?php

/**
 * Variables supplied by public/admin/users.php 
 * @var array $users
 */
include VIEW_PATH . '/layouts/header.php';
?>
<main class="container-xxl px-4 py-5">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="h2 fw-bold mb-1">Users</h1>
      <p class="text-muted mb-0">Staff and admin accounts.</p>
    </div>
    <a href="add_user.php" class="btn btn-primary">Add user</a>
  </div>


  <div class="clinic-card p-0 overflow-hidden">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>Name</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $row): ?>
            <tr>
              <td class="fw-semibold"><?= htmlspecialchars($row['name']) ?></td>
              <td><?= htmlspecialchars($row['username']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td>
                <?php if ($row['role'] == 'admin'): ?>
                  <span class="badge rounded-pill text-bg-primary">Admin</span>
                <?php else: ?>
                  <span class="badge rounded-pill text-bg-secondary">Staff</span>
                <?php endif; ?>
              </td>
              <td class="text-end">
                <button type="button" class="btn btn-sm btn-outline-primary" disabled>Edit</button>
                <?php if ($row['role'] === 'admin'): ?>
                  <button type="button" class="btn btn-sm btn-outline-secondary" disabled>Delete</button>
                <?php else: ?>
                  <button type="button" class="btn btn-sm btn-outline-danger">Delete</button>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>