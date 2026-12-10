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
    <button type="button" class="btn btn-primary"
      data-bs-toggle="modal" data-bs-target="#userModal">
      Add user
    </button>
  </div>

  <?php if ($success): ?>
    <div class="alert alert-success" role="alert">
      <i class="bi bi-check-circle-fill"></i>
      <?= htmlspecialchars($successMessage) ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($deleteError)): ?>
  <div class="alert alert-danger" role="alert"><?= htmlspecialchars($deleteError) ?></div>
<?php endif; ?>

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
                <div class="d-inline-flex gap-1">
                  <button type="button" class="btn btn-icon btn-outline-primary"
                    title="Edit user"
                    data-bs-toggle="modal"
                    data-bs-target="#userModal"
                    data-id="<?= (int) $row['user_id'] ?>"
                    data-name="<?= htmlspecialchars($row['name']) ?>"
                    data-username="<?= htmlspecialchars($row['username']) ?>"
                    data-email="<?= htmlspecialchars($row['email']) ?>"
                    data-role="<?= htmlspecialchars($row['role']) ?>">

                    <i class="bi bi-pencil-square"></i>
                  </button>
                  <?php if ($row['role'] === 'admin'): ?>
                    <button type="button" class="btn btn-icon btn-outline-secondary" disabled><i class="bi bi-trash"></i></button>
                  <?php else: ?>
                    <form method="post" action="users.php" class="d-inline"
                      onsubmit="return confirm('Delete this user?');">
                      <input type="hidden" name="do" value="delete">
                      <input type="hidden" name="user_id" value="<?= (int) $row['user_id'] ?>">
                      <button type="submit" class="btn btn-icon btn-outline-danger"
                        title="Delete user" aria-label="Delete user">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>


  <!-- Add User Modal -->
  <div class="modal fade" id="userModal" tabindex="-1"
    aria-labelledby="userTitle" aria-hidden="true">

    <div class="modal-dialog">
      <div class="modal-content">

        <form id="addUserForm" action="users.php" method="post" novalidate>
          <input type="hidden" name="user_id" id="m_user_id"
            value="<?= (int) ($_POST['user_id'] ?? 0) ?: '' ?>">
          <div class="modal-header">
            <h2 class="modal-title h5" id="userTitle">
              <?= !empty($_POST['user_id']) ? 'Edit user' : 'Add user' ?>
            </h2>
            <button type="button" class="btn-close"
              data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body">

            <?php if ($errors): ?>
              <div class="alert alert-danger" role="alert">
                <?php foreach ($errors as $error): ?>
                  <div>
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <?= htmlspecialchars($error) ?>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <div class="mb-3">
              <label class="form-label" for="full_name">
                Full name <span class="text-danger">*</span>
              </label>
              <input type="text" id="full_name" name="full_name"
                class="form-control" required maxlength="100"
                pattern="[A-Za-z ]{2,100}"
                placeholder="e.g. Nimal Perera"
                value="<?= htmlspecialchars($old['full_name']) ?>">
              <div class="invalid-feedback">
                Enter the full name (letters and spaces only).
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label" for="username">
                Username <span class="text-danger">*</span>
              </label>
              <input type="text" id="username" name="username"
                class="form-control" required minlength="3"
                maxlength="50" autocomplete="off"
                placeholder="Enter a username"
                value="<?= htmlspecialchars($old['username']) ?>">
              <div class="invalid-feedback">
                Username must be 3 to 50 characters.
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label" for="email">
                Email <span class="text-danger">*</span>
              </label>
              <input type="email" id="email" name="email"
                class="form-control" required maxlength="255"
                placeholder="name@example.com"
                value="<?= htmlspecialchars($old['email']) ?>">
              <div class="invalid-feedback">
                Enter a valid email address.
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label" for="password">
                Password <span class="text-danger">*</span>
              </label>
              <div class="input-group has-validation">
                <input type="password" id="password" name="password"
                  class="form-control" required minlength="8"
                  maxlength="100" autocomplete="new-password"
                  placeholder="At least 8 characters">
                <button class="btn-toggle" type="button"
                  data-toggle-password="password"
                  aria-label="Show password">
                  <i class="bi bi-eye"></i>
                </button>
                <div class="invalid-feedback">
                  Password must be at least 8 characters.
                </div>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label" for="confirm_password">
                Confirm password <span class="text-danger">*</span>
              </label>
              <div class="input-group has-validation">
                <input type="password" id="confirm_password"
                  name="confirm_password" class="form-control"
                  required maxlength="100" autocomplete="new-password"
                  placeholder="Re-enter the password">
                <button class="btn-toggle" type="button"
                  data-toggle-password="confirm_password"
                  aria-label="Show password">
                  <i class="bi bi-eye"></i>
                </button>
                <div class="invalid-feedback">
                  Passwords do not match.
                </div>
              </div>
            </div>

            <div class="mb-2">
              <label class="form-label" for="role">
                Role <span class="text-danger">*</span>
              </label>
              <select id="role" name="role" class="form-select" required>
                <option value="staff"
                  <?= $old['role'] === 'staff' ? 'selected' : '' ?>>
                  Staff
                </option>
                <option value="admin"
                  <?= $old['role'] === 'admin' ? 'selected' : '' ?>>
                  Admin
                </option>
              </select>
            </div>

          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary"
              data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary" id="userSubmit">
              <?= !empty($_POST['user_id']) ? 'Save changes' : 'Create user' ?>
            </button>
          </div>

        </form>
      </div>
    </div>
  </div>
  <script>
    const addUserForm = document.getElementById('addUserForm');
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('confirm_password');

    // Check whether passwords match
    function checkMatch() {
      if (passwordInput.value === confirmInput.value) {
        confirmInput.setCustomValidity('');
      } else {
        confirmInput.setCustomValidity('Passwords do not match');
      }
    }

    passwordInput.addEventListener('input', checkMatch);
    confirmInput.addEventListener('input', checkMatch);

    // Form validation
    addUserForm.addEventListener('submit', function(event) {
      checkMatch();

      if (!addUserForm.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }

      addUserForm.classList.add('was-validated');
    });

    // Show / hide password
    function setupToggle(button) {
      button.addEventListener('click', function() {
        const input = document.getElementById(
          button.getAttribute('data-toggle-password')
        );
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

    document.querySelectorAll('[data-toggle-password]').forEach(setupToggle);

    <?php if (!empty($errors)): ?>
      <?php if (!empty($_POST['user_id'])): ?>
        passwordInput.required = false;
        confirmInput.required = false;
      <?php endif; ?>
      bootstrap.Modal.getOrCreateInstance(
        document.getElementById('userModal')
      ).show();
    <?php endif; ?>

    const userModalElement = document.getElementById('userModal');

    userModalElement.addEventListener('show.bs.modal', function(event) {

      const button = event.relatedTarget;
      if (!button) return;

      // Reset form and validation
      addUserForm.reset();
      addUserForm.classList.remove('was-validated');

      if (button.dataset.id) {

        // Edit mode
        document.getElementById('userTitle').textContent = 'Edit user';
        document.getElementById('userSubmit').textContent = 'Save changes';

        document.getElementById('m_user_id').value = button.dataset.id;
        document.getElementById('full_name').value = button.dataset.name;
        document.getElementById('username').value = button.dataset.username;
        document.getElementById('email').value = button.dataset.email;
        document.getElementById('role').value = button.dataset.role;

        // Password is optional when editing
        passwordInput.required = false;
        confirmInput.required = false;

      } else {

        // Add mode
        document.getElementById('userTitle').textContent = 'Add user';
        document.getElementById('userSubmit').textContent = 'Create user';

        document.getElementById('m_user_id').value = '';

        passwordInput.required = true;
        confirmInput.required = true;
      }
    });
  </script>
</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>