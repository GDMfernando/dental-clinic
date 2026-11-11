<?php
/**
 * Variables supplied by public/staff/availability_form.php
 * @var array $errors
 * @var array $old
 * @var array $dentists
 * @var int   $editId
 */
include VIEW_PATH . '/layouts/header.php';
?>
<main class="container-xxl px-4 py-5">
  <div class="mx-auto" style="max-width: 440px;">

    <div class="text-center mb-4">
      <h1 class="h2 fw-bold mb-1"><?= $editId > 0 ? 'Edit availability' : 'Add availability' ?></h1>
      <p class="text-muted mb-0">Set when a dentist is available.</p>
    </div>

    <div class="clinic-card">

      <?php if ($errors): ?>
        <div class="alert alert-danger" role="alert">
          <?php foreach ($errors as $error): ?>
            <div><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if (!$dentists): ?>
        <div class="alert alert-warning" role="alert">
          No dentists exist yet. An admin must add a dentist first.
        </div>
      <?php endif; ?>

      <form id="availabilityForm" action="" method="post" novalidate>
        <input type="hidden" name="availability_id" value="<?= (int) $editId ?>">

        <div class="mb-3">
          <label class="form-label" for="dentist_id">Dentist <span class="text-danger">*</span></label>
          <select id="dentist_id" name="dentist_id" class="form-select" required>
            <option value="">Select a dentist</option>
            <?php foreach ($dentists as $d): ?>
              <option value="<?= (int) $d['dentist_id'] ?>"
                <?= (string) $d['dentist_id'] === $old['dentist_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($d['full_name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <div class="invalid-feedback">Choose a dentist.</div>
        </div>

        <div class="mb-3">
          <label class="form-label" for="date">Date <span class="text-danger">*</span></label>
          <input type="date" id="date" name="date" class="form-control" required
                 <?= $editId > 0 ? '' : 'min="' . date('Y-m-d') . '"' ?>
                 value="<?= htmlspecialchars($old['date']) ?>">
          <div class="invalid-feedback">Choose a valid date (not in the past).</div>
        </div>

        <div class="mb-3">
          <label class="form-label" for="session">Session <span class="text-danger">*</span></label>
          <select id="session" name="session" class="form-select" required>
            <option value="morning" <?= $old['session'] === 'morning' ? 'selected' : '' ?>>Morning</option>
            <option value="evening" <?= $old['session'] === 'evening' ? 'selected' : '' ?>>Evening</option>
          </select>
        </div>

        <div class="row">
          <div class="col-6 mb-3">
            <label class="form-label" for="start_time">Start <span class="text-danger">*</span></label>
            <input type="time" id="start_time" name="start_time" class="form-control" required
                   value="<?= htmlspecialchars($old['start_time']) ?>">
            <div class="invalid-feedback">Enter the start time.</div>
          </div>
          <div class="col-6 mb-3">
            <label class="form-label" for="end_time">End <span class="text-danger">*</span></label>
            <input type="time" id="end_time" name="end_time" class="form-control" required
                   value="<?= htmlspecialchars($old['end_time']) ?>">
            <div class="invalid-feedback">End must be later than start.</div>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label" for="slot_duration">Slot length <span class="text-danger">*</span></label>
          <select id="slot_duration" name="slot_duration" class="form-select" required>
            <?php foreach (['10', '15', '20', '30'] as $mins): ?>
              <option value="<?= $mins ?>" <?= $old['slot_duration'] === $mins ? 'selected' : '' ?>>
                <?= $mins ?> minutes
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-4">
          <label class="form-label" for="status">Status <span class="text-danger">*</span></label>
          <select id="status" name="status" class="form-select" required>
            <option value="available" <?= $old['status'] === 'available' ? 'selected' : '' ?>>Available</option>
            <option value="not_available" <?= $old['status'] === 'not_available' ? 'selected' : '' ?>>Not available</option>
          </select>
        </div>

        <button class="btn btn-primary btn-confirm w-100" type="submit">
          <?= $editId > 0 ? 'Save changes' : 'Add availability' ?>
        </button>
        <a href="availability.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
      </form>
    </div>
  </div>
</main>

<script>
  // Browser-side validation for the availability form.
  const availabilityForm = document.getElementById('availabilityForm');
  const startInput = document.getElementById('start_time');
  const endInput = document.getElementById('end_time');

  // Mark the end time invalid when it is not later than the start time
  function checkTimes() {
    if (startInput.value !== '' && endInput.value !== '' && endInput.value <= startInput.value) {
      endInput.setCustomValidity('End must be later than start');
    } else {
      endInput.setCustomValidity('');
    }
  }

  startInput.addEventListener('input', checkTimes);
  endInput.addEventListener('input', checkTimes);

  availabilityForm.addEventListener('submit', function (event) {
    checkTimes();
    if (!availabilityForm.checkValidity()) {
      event.preventDefault();
      event.stopPropagation();
    }
    availabilityForm.classList.add('was-validated');
  });
</script>

<?php include VIEW_PATH . '/layouts/footer.php'; ?>