<?php
/**
 * Variables supplied by public/staff/availability.php
 * @var array      $rows
 * @var array|null $flash
 * @var array $dentist
 */
include VIEW_PATH . '/layouts/header.php';
?>
<main class="container-xxl px-4 py-5">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 fw-bold mb-0"><?= htmlspecialchars($dentist['full_name']) ?></h1>

      <a href="availability_form.php?dentist_id=<?= (int) $dentist['dentist_id'] ?>" class="btn btn-primary">Add availability</a>
  </div>
<p class="text-muted mb-0">Availability and time slots</p>
  <?php if ($flash): ?>
    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>" role="alert">
      <?= htmlspecialchars($flash['msg']) ?>
    </div>
  <?php endif; ?>

  <div class="clinic-card">
    <?php if (!$rows): ?>
      <p class="text-muted mb-0">No availability added yet.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th>Date</th>
              <th>Session</th>
              <th>Start</th>
              <th>End</th>
              <th>Slot (min)</th>
              <th>Status</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><?= htmlspecialchars(date('d M Y', strtotime($r['date']))) ?></td>
                <td><?= htmlspecialchars(ucfirst($r['session'])) ?></td>
                <td><?= htmlspecialchars(substr($r['start_time'], 0, 5)) ?></td>
                <td><?= htmlspecialchars(substr($r['end_time'], 0, 5)) ?></td>
                <td><?= (int) $r['slot_duration'] ?></td>
                <td>
                  <?php if ($r['status'] === 'available'): ?>
                    <span class="badge text-bg-success">Available</span>
                  <?php else: ?>
                    <span class="badge text-bg-secondary">Not available</span>
                  <?php endif; ?>
                </td>
                <td class="text-end">
                  <a href="availability_form.php?id=<?= (int) $r['availability_id'] ?>&dentist_id=<?= (int) $dentist['dentist_id'] ?>"
                     class="btn btn-sm btn-outline-primary">Edit</a>

                  <form method="post" action="availability.php" class="d-inline"
                        onsubmit="return confirm('Delete this availability?');">
                    <input type="hidden" name="dentist_id" value="<?= (int) $dentist['dentist_id'] ?>">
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