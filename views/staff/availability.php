<?php

/**
 * Variables supplied by public/staff/availability.php
 * @var array      $rows
 * @var array|null $flash
 * @var array $dentist
 */
include_once VIEW_PATH . '/layouts/pagination.php';
$pg = paginate($rows, 10);
include VIEW_PATH . '/layouts/header.php';
?>
<main class="container-xxl px-4 py-5">

  <div class="mb-4">
    <a href="<?= BASE_URL ?>/admin/dentists.php" class="btn btn-sm btn-outline-secondary mb-3">
      <i class="bi bi-arrow-left me-1"></i>Back
    </a>
    <h1 class="h2 fw-bold mb-1"><?= htmlspecialchars($dentist['full_name']) ?></h1>
    <p class="text-muted mb-0">Availability and time slots</p>
  </div>
  <?php if ($flash): ?>
    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>" role="alert">
      <?= htmlspecialchars($flash['msg']) ?>
    </div>
  <?php endif; ?>

  <div class="clinic-card mt-4 mb-4">
    <h2 class="h5 fw-bold mb-3">Add availability</h2>
    <form method="post" action="availability_form.php?dentist_id=<?= (int) $dentist['dentist_id'] ?>"
      class="row g-3 align-items-end">


      <div class="col-6 col-md-2">
        <label class="form-label" for="new_date">Date</label>
        <input type="date" id="new_date" name="date" class="form-control" required
          min="<?= date('Y-m-d') ?>">
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label" for="new_session">Session</label>
        <select id="new_session" name="session" class="form-select">
          <option value="morning">Morning</option>
          <option value="evening">Evening</option>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label" for="new_start">Start</label>
        <input type="time" id="new_start" name="start_time" class="form-control" required>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label" for="new_end">End</label>
        <input type="time" id="new_end" name="end_time" class="form-control" required>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label" for="new_slot">Slot length</label>
        <select id="new_slot" name="slot_duration" class="form-select">
          <option value="10">10 min</option>
          <option value="15" selected>15 min</option>
          <option value="20">20 min</option>
          <option value="30">30 min</option>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label" for="new_status">Status</label>
        <select id="new_status" name="status" class="form-select">
          <option value="available" selected>Available</option>
          <option value="not_available">Not available</option>
        </select>
      </div>
      <div class="col-12 col-md-2 ms-auto">
        <button type="submit" class="btn btn-primary w-100">Add availability</button>
      </div>
    </form>
  </div>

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
            <?php foreach ($pg['items'] as $r): ?>
              <tr>
                <td><?= htmlspecialchars(date('d M Y', strtotime($r['date']))) ?></td>
                <td><?= htmlspecialchars(ucfirst($r['session'])) ?></td>
                <td><?= htmlspecialchars(substr($r['start_time'], 0, 5)) ?></td>
                <td><?= htmlspecialchars(substr($r['end_time'], 0, 5)) ?></td>
                <td><?= (int) $r['slot_duration'] ?></td>
                <td>
                  <?php if ($r['status'] === 'available'): ?>
                    <span class="badge rounded-pill text-bg-success">Available</span>
                  <?php else: ?>
                    <span class="badge rounded-pill text-bg-secondary">Not available</span>
                  <?php endif; ?>
                </td>
                <td class="text-end">
                  <div class="d-inline-flex gap-1">
                    <button type="button" class="btn btn-icon btn-outline-primary"
                      title="Edit availability" aria-label="Edit availability"
                      data-bs-toggle="modal" data-bs-target="#editAvailabilityModal"
                      data-id="<?= (int) $r['availability_id'] ?>"
                      data-date="<?= htmlspecialchars($r['date']) ?>"
                      data-session="<?= htmlspecialchars($r['session']) ?>"
                      data-start="<?= htmlspecialchars(substr($r['start_time'], 0, 5)) ?>"
                      data-end="<?= htmlspecialchars(substr($r['end_time'], 0, 5)) ?>"
                      data-slot="<?= (int) $r['slot_duration'] ?>"
                      data-status="<?= htmlspecialchars($r['status']) ?>">
                      <i class="bi bi-pencil-square"></i>
                    </button>

                    <form method="post" action="availability.php" class="d-inline"
                      onsubmit="return confirm('Delete this availability?');">
                      <input type="hidden" name="dentist_id" value="<?= (int) $dentist['dentist_id'] ?>">
                      <input type="hidden" name="delete_id" value="<?= (int) $r['availability_id'] ?>">
                      <button type="submit" class="btn btn-icon btn-outline-danger"
                        title="Delete availability" aria-label="Delete availability">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php render_pagination($pg); ?>
    <?php endif; ?>

  </div>
  <div class="modal fade" id="editAvailabilityModal" tabindex="-1" aria-labelledby="editAvailabilityLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="post" id="editAvailabilityForm"
          action="availability_form.php?dentist_id=<?= (int) $dentist['dentist_id'] ?>">
          <input type="hidden" name="availability_id" id="e_id">

          <div class="modal-header">
            <h2 class="modal-title h5" id="editAvailabilityLabel">Edit availability</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label" for="e_date">Date</label>
              <input type="date" id="e_date" name="date" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label" for="e_session">Session</label>
              <select id="e_session" name="session" class="form-select">
                <option value="morning">Morning</option>
                <option value="evening">Evening</option>
              </select>
            </div>
            <div class="row">
              <div class="col-6 mb-3">
                <label class="form-label" for="e_start">Start</label>
                <input type="time" id="e_start" name="start_time" class="form-control" required>
              </div>
              <div class="col-6 mb-3">
                <label class="form-label" for="e_end">End</label>
                <input type="time" id="e_end" name="end_time" class="form-control" required>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label" for="e_slot">Slot length</label>
              <select id="e_slot" name="slot_duration" class="form-select">
                <option value="10">10 min</option>
                <option value="15">15 min</option>
                <option value="20">20 min</option>
                <option value="30">30 min</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label" for="e_status">Status</label>
              <select id="e_status" name="status" class="form-select">
                <option value="available">Available</option>
                <option value="not_available">Not available</option>
              </select>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Save changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>
<script>
  // End time must be later than the start time (browser check)
  function checkEnd(startInput, endInput) {
    if (startInput.value !== '' && endInput.value !== '' && endInput.value <= startInput.value) {
      endInput.setCustomValidity('End must be later than start');
    } else {
      endInput.setCustomValidity('');
    }
  }

  // Add form
  const newStart = document.getElementById('new_start');
  const newEnd = document.getElementById('new_end');
  newStart.addEventListener('input', function() {
    checkEnd(newStart, newEnd);
  });
  newEnd.addEventListener('input', function() {
    checkEnd(newStart, newEnd);
  });

  // Edit popup
  const editModal = document.getElementById('editAvailabilityModal');
  const editForm = document.getElementById('editAvailabilityForm');
  const editStart = document.getElementById('e_start');
  const editEnd = document.getElementById('e_end');
  editStart.addEventListener('input', function() {
    checkEnd(editStart, editEnd);
  });
  editEnd.addEventListener('input', function() {
    checkEnd(editStart, editEnd);
  });

  // Each time the popup opens, clear it and fill in the row's values
  editModal.addEventListener('show.bs.modal', function(event) {
    const button = event.relatedTarget;
    editForm.reset();
    document.getElementById('e_id').value = button.dataset.id;
    document.getElementById('e_date').value = button.dataset.date;
    document.getElementById('e_session').value = button.dataset.session;
    editStart.value = button.dataset.start;
    editEnd.value = button.dataset.end;
    document.getElementById('e_slot').value = button.dataset.slot;
    document.getElementById('e_status').value = button.dataset.status;
    checkEnd(editStart, editEnd);
  });
</script>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>