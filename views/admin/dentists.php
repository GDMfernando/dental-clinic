<?php
/**
 * Variables supplied by public/admin/dentists.php
 * @var array      $dentists
 * @var array|null $flash
 */
include VIEW_PATH . '/layouts/header.php';
?>
<main class="container-xxl px-4 py-5">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 fw-bold mb-0">Dentists</h1>
    <a href="dentist_form.php" class="btn btn-primary">Add dentist</a>
  </div>

  <?php if ($flash): ?>
    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>" role="alert">
      <?= htmlspecialchars($flash['msg']) ?>
    </div>
  <?php endif; ?>

  <div class="clinic-card">
    <?php if (!$dentists): ?>
      <p class="text-muted mb-0">No dentists added yet.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th>Name</th>
              <th>Contact number</th>
              <th>Email</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($dentists as $d): ?>
              <tr>
                <td><?= htmlspecialchars($d['full_name']) ?></td>
                <td><?= htmlspecialchars((string) $d['contact_number']) ?></td>
                <td><?= htmlspecialchars((string) $d['email']) ?></td>
                <td class="text-end">
                  <a href="dentist_form.php?id=<?= (int) $d['dentist_id'] ?>"
                     class="btn btn-sm btn-outline-primary">Edit</a>

                  <form method="post" action="dentists.php" class="d-inline"
                        onsubmit="return confirm('Delete this dentist?');">
                    <input type="hidden" name="delete_id" value="<?= (int) $d['dentist_id'] ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>