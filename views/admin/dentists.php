<?php

/**
 * Variables supplied by public/admin/dentists.php
 * @var array      $dentists
 * @var array|null $flash
 * @var bool $showInactive
 * @var bool $showActive
 * @var bool $isAdmin.
 */
include VIEW_PATH . '/layouts/header.php';
?>
<main class="container-xxl px-4 py-5">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 fw-bold mb-0">Dentists</h1>
    <?php if ($isAdmin): ?> 
    <a href="dentist_form.php" class="btn btn-primary">Add dentist</a>
    <?php endif; ?>
  </div>
  <?php if ($isAdmin): ?>
  <form method="get" action="dentists.php" class="d-flex align-items-center gap-3 mb-3">
    <input type="hidden" name="filter" value="1">

    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="active" id="fActive"
        <?= $showActive ? 'checked' : '' ?>>
      <label class="form-check-label" for="fActive">Active</label>
    </div>

    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="inactive" id="fInactive"
        <?= $showInactive ? 'checked' : '' ?>>
      <label class="form-check-label" for="fInactive">Inactive</label>
    </div>

    <button type="submit" class="btn btn-sm btn-outline-secondary">Apply</button>
  </form>
  <?php endif; ?>
  <?php if ($flash): ?>
    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>" role="alert">
      <?= htmlspecialchars($flash['msg']) ?>
    </div>
  <?php endif; ?>

  <div class="clinic-card">
    <?php if (!$dentists): ?>
      <p class="text-muted mb-0">No dentists match this filter.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
<th>Name</th>
<th>Contact number</th>
<th>Email</th>
<?php if ($isAdmin): ?><th>Status</th><?php endif; ?>
<th>Availability</th>
<?php if ($isAdmin): ?><th class="text-end">Actions</th><?php endif; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($dentists as $d): ?>
              <tr>
                <td><?= htmlspecialchars($d['full_name']) ?></td>
                <td><?= htmlspecialchars((string) $d['contact_number']) ?></td>
                <td><?= htmlspecialchars((string) $d['email']) ?></td>
                <?php if ($isAdmin): ?>
                <td>
                  <?php if ($d['is_active'] == 1): ?>
                    <span class="badge rounded-pill text-bg-success">Active</span>
                  <?php else: ?>
                    <span class="badge rounded-pill text-bg-secondary">Inactive</span>
                  <?php endif; ?>
                </td> <?php endif; ?>
                <td>
                  <?php if ($d['is_active'] == 1): ?>
                    <a href="<?= BASE_URL ?>/staff/availability.php?dentist_id=<?= (int) $d['dentist_id'] ?>"
                      class="btn btn-sm btn-outline-primary">Availability</a>
                  <?php endif; ?>
                </td>
                <?php if ($isAdmin): ?>
                <td class="text-end">
                  <a href="dentist_form.php?id=<?= (int) $d['dentist_id'] ?>"
                    class="btn btn-sm btn-outline-primary">Edit</a>

                  <form method="post" action="dentists.php" class="d-inline">
                    <input type="hidden" name="dentist_id" value="<?= (int) $d['dentist_id'] ?>">
                    <?php if ($d['is_active'] == 1): ?>
                      <input type="hidden" name="do" value="deactivate">
                      <button type="submit" class="btn btn-sm btn-outline-danger"
                        onclick="return confirm('Deactivate this dentist? Past appointment history will be kept.');">Deactivate</button>
                    <?php else: ?>
                      <input type="hidden" name="do" value="restore">
                      <button type="submit" class="btn btn-sm btn-outline-success">Restore</button>
                    <?php endif; ?>
                  </form>
                </td> <?php endif; ?>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>