<?php include VIEW_PATH . '/layouts/header.php'; ?>
<main class="container-xxl px-4 py-5">
  <div class="mx-auto" style="max-width: 440px;">

    <div class="text-center mb-4">
      <h1 class="h2 fw-bold mb-1"><?= $editId > 0 ? 'Edit dentist' : 'Add dentist' ?></h1>
      <p class="text-muted mb-0">Enter the dentist's details.</p>
    </div>

    <div class="clinic-card">

      <?php if ($errors): ?>
        <div class="alert alert-danger" role="alert">
          <?php foreach ($errors as $error): ?>
            <div><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form id="dentistForm" action="" method="post" novalidate>
        <input type="hidden" name="dentist_id" value="<?= (int) $editId ?>">

        <div class="mb-3">
          <label class="form-label" for="full_name">Full name <span class="text-danger">*</span></label>
          <input type="text" id="full_name" name="full_name" class="form-control"
                 placeholder="e.g. Dr. Nimal Perera" required maxlength="100"
                 pattern="[A-Za-z. ]{2,100}"
                 value="<?= htmlspecialchars($old['full_name']) ?>">
          <div class="invalid-feedback">Enter the name (letters, spaces and dots only).</div>
        </div>

        <div class="mb-3">
          <label class="form-label" for="contact_number">Contact number <span class="text-danger">*</span></label>
          <input type="tel" id="contact_number" name="contact_number" class="form-control"
                 placeholder="07XXXXXXXX" required maxlength="10"
                 pattern="07[0-9]{8}"
                 value="<?= htmlspecialchars($old['contact_number']) ?>">
          <div class="invalid-feedback">Enter 10 digits starting with 07.</div>
        </div>

        <div class="mb-4">
          <label class="form-label" for="email">Email</label>
          <input type="email" id="email" name="email" class="form-control"
                 placeholder="name@example.com" maxlength="255"
                 value="<?= htmlspecialchars($old['email']) ?>">
          <div class="invalid-feedback">Enter a valid email address.</div>
        </div>

        <button class="btn btn-primary btn-confirm w-100" type="submit">
          <?= $editId > 0 ? 'Save changes' : 'Add dentist' ?>
        </button>
        <a href="dentists.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
      </form>
    </div>
  </div>
</main>

<script>
  // Browser-side validation. Wrapped in a function so its variable names
  // cannot clash with the ones in app.js.
  (function () {
    const dentistForm = document.getElementById('dentistForm');

    dentistForm.addEventListener('submit', function (event) {
      if (!dentistForm.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      dentistForm.classList.add('was-validated');
    });
  })();
</script>

<?php include VIEW_PATH . '/layouts/footer.php'; ?>