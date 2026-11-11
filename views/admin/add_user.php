<?php $pageTitle = 'Add User'; include VIEW_PATH . '/layouts/header.php'; ?>
<main class="container-xxl px-4 py-5">
  <div class="mx-auto" style="max-width: 440px;">
<a href="index.php" class="btn btn-outline-secondary btn-sm mb-3">Back to dashboard</a>
    <div class="text-center mb-4">
      <h1 class="h2 fw-bold mb-1">Add user</h1>
      <p class="text-muted mb-0">Create a staff or admin account.</p>
    </div>

    <div class="clinic-card">

      <?php if ($success): ?>
        <div class="alert alert-success" role="alert">
          <i class="bi bi-check-circle-fill"></i> User created successfully.
        </div>
      <?php endif; ?>

      <?php if ($errors): ?>
        <div class="alert alert-danger" role="alert">
          <?php foreach ($errors as $error): ?>
            <div><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form id="addUserForm" action="" method="post" novalidate>

        <div class="mb-3">
          <label class="form-label" for="full_name">Full name <span class="text-danger">*</span></label>
          <input type="text" id="full_name" name="full_name" class="form-control"
                 placeholder="e.g. Nimal Perera" required maxlength="100"
                 pattern="[A-Za-z ]{2,100}"
                 value="<?= htmlspecialchars($old['full_name']) ?>">
          <div class="invalid-feedback">Enter the full name (letters and spaces only).</div>
        </div>

        <div class="mb-3">
          <label class="form-label" for="username">Username <span class="text-danger">*</span></label>
          <input type="text" id="username" name="username" class="form-control"
                 placeholder="Enter a username" required minlength="3" maxlength="50"
                 autocomplete="off"
                 value="<?= htmlspecialchars($old['username']) ?>">
          <div class="invalid-feedback">Enter a username (at least 3 characters).</div>
        </div>

        <div class="mb-3">
          <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
          <input type="email" id="email" name="email" class="form-control"
                 placeholder="name@example.com" required maxlength="255"
                 value="<?= htmlspecialchars($old['email']) ?>">
          <div class="invalid-feedback">Enter a valid email address.</div>
        </div>

        <div class="mb-3">
          <label class="form-label" for="password">Password <span class="text-danger">*</span></label>
          <div class="input-group has-validation">
            <input type="password" id="password" name="password" class="form-control"
                   placeholder="At least 8 characters" required minlength="8" maxlength="100"
                   autocomplete="new-password">
            <button class="btn-toggle" type="button" data-toggle-password="password"
                    aria-label="Show password">
              <i class="bi bi-eye"></i>
            </button>
            <div class="invalid-feedback">Password must be at least 8 characters.</div>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label" for="confirm_password">Confirm password <span class="text-danger">*</span></label>
          <div class="input-group has-validation">
            <input type="password" id="confirm_password" name="confirm_password" class="form-control"
                   placeholder="Re-enter the password" required maxlength="100"
                   autocomplete="new-password">
            <button class="btn-toggle" type="button" data-toggle-password="confirm_password"
                    aria-label="Show password">
              <i class="bi bi-eye"></i>
            </button>
            <div class="invalid-feedback">Passwords do not match.</div>
          </div>
        </div>

        <div class="mb-4">
          <label class="form-label" for="role">Role <span class="text-danger">*</span></label>
          <select id="role" name="role" class="form-select" required>
            <option value="staff" <?= $old['role'] === 'staff' ? 'selected' : '' ?>>Staff</option>
            <option value="admin" <?= $old['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
          </select>
        </div>

        <button class="btn btn-primary btn-confirm w-100" type="submit">Create user</button>
      </form>
    </div>
        <p class="text-center mt-3 mb-0">
      <a href="index.php" class="btn btn-outline-secondary btn-sm">Back to dashboard</a>
    </p>
  </div>
</main>

<script>
  // Browser-side validation for the Add user form.
  // The variable names are unique, so they do not clash with app.js.
  const addUserForm = document.getElementById('addUserForm');
  const passwordInput = document.getElementById('password');
  const confirmInput = document.getElementById('confirm_password');

  // Mark the confirm field invalid when the two passwords differ
  function checkMatch() {
    if (passwordInput.value === confirmInput.value) {
      confirmInput.setCustomValidity('');
    } else {
      confirmInput.setCustomValidity('Passwords do not match');
    }
  }

  passwordInput.addEventListener('input', checkMatch);
  confirmInput.addEventListener('input', checkMatch);

  // Block the submit only when the form is invalid
  addUserForm.addEventListener('submit', function (event) {
    checkMatch();
    if (!addUserForm.checkValidity()) {
      event.preventDefault();
      event.stopPropagation();
    }
    addUserForm.classList.add('was-validated');
  });

  // Show / hide password button
  function setupToggle(button) {
    button.addEventListener('click', function () {
      const input = document.getElementById(button.getAttribute('data-toggle-password'));
      const icon = button.querySelector('i');

      if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
      } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
      }
    });
  }

  const toggleButtons = document.querySelectorAll('[data-toggle-password]');
  for (let i = 0; i < toggleButtons.length; i++) {
    setupToggle(toggleButtons[i]);
  }
</script>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>