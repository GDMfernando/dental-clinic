<?php

/**
 * Variables supplied by public/admin/dentists.php
 * @var array      $dentists
 * @var array|null $flash
 * @var bool $showInactive
 * @var bool $showActive
 * @var bool $isAdmin
 */
include_once VIEW_PATH . '/layouts/pagination.php';
$pg = paginate($dentists, 10);
include VIEW_PATH . '/layouts/header.php';
?>
<main class="container-xxl px-4 py-5">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 fw-bold mb-0">Dentists</h1>
    <?php if ($isAdmin): ?>
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#dentistModal">Add dentist</button>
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

      <button type="submit" class="btn btn-sm btn-outline-primary px-3">
        <i class="bi bi-funnel me-1"></i>Apply
      </button>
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
            <?php foreach ($pg['items'] as $d): ?>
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
                    <div class="d-inline-flex gap-1">
                      <button type="button" class="btn btn-icon btn-outline-primary"
                        title="Edit dentist" aria-label="Edit dentist"
                        data-bs-toggle="modal" data-bs-target="#dentistModal"
                        data-id="<?= (int) $d['dentist_id'] ?>"
                        data-name="<?= htmlspecialchars($d['full_name']) ?>"
                        data-phone="<?= htmlspecialchars((string) $d['contact_number']) ?>"
                        data-email="<?= htmlspecialchars((string) $d['email']) ?>">
                        <i class="bi bi-pencil-square"></i>
                      </button>

                      <form method="post" action="dentists.php" class="d-inline">
                        <input type="hidden" name="dentist_id" value="<?= (int) $d['dentist_id'] ?>">
                        <?php if ($d['is_active'] == 1): ?>
                          <input type="hidden" name="do" value="deactivate">
                          <button type="submit" class="btn btn-icon btn-outline-danger"
                            title="Deactivate dentist" aria-label="Deactivate dentist"
                            onclick="return confirm('Deactivate this dentist? Past appointment history will be kept.');">
                            <i class="bi bi-person-x"></i>
                          </button>
                        <?php else: ?>
                          <input type="hidden" name="do" value="restore">
                          <button type="submit" class="btn btn-icon btn-outline-success"
                            title="Restore dentist" aria-label="Restore dentist">
                            <i class="bi bi-arrow-counterclockwise"></i>
                          </button>
                        <?php endif; ?>
                      </form>
                    </div>
                  </td>
                <?php endif; ?>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php render_pagination($pg); ?>
    <?php endif; ?>
  </div>
  <?php if ($isAdmin): ?>
    <div class="modal fade" id="dentistModal" tabindex="-1" aria-labelledby="dentistTitle" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <form method="post" action="dentist_form.php" id="dentistForm" novalidate>
            <input type="hidden" name="dentist_id" id="m_id">
            <div class="modal-header">
              <h2 class="modal-title h5" id="dentistTitle">Add dentist</h2>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
              <div class="mb-3">
                <label class="form-label" for="m_full_name">Full name <span class="text-danger">*</span></label>
                <input type="text" id="m_full_name" name="full_name" class="form-control"
                  required maxlength="100" pattern="[A-Za-z. ]{2,50}">
                <div class="invalid-feedback">Enter the name (letters, spaces and dots only).</div>
              </div>
              <div class="mb-3">
                <label class="form-label" for="m_contact">Contact number <span class="text-danger">*</span></label>
                <input type="tel" id="m_contact" name="contact_number" class="form-control"
                  required maxlength="10" pattern="07[0-9]{8}" placeholder="07XXXXXXXX">
                <div class="invalid-feedback">Contact number must be 10 digits starting with 07.</div>
              </div>
              <div class="mb-3">
                <label class="form-label" for="m_email">Email<span class="text-danger">*</span></label>
                <input type="email" id="m_email" name="email" class="form-control" required maxlength="255">
                <div class="invalid-feedback">Enter a valid email address.</div>
              </div>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary" id="dentistSubmit">Add dentist</button>
            </div>

          </form>
        </div>
      </div>
    </div>

    <script>
      // Browser-side validation for the Add dentist popup.
      const dentistForm = document.getElementById('dentistForm');

      dentistForm.addEventListener('submit', function(event) {
        if (!dentistForm.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }
        dentistForm.classList.add('was-validated');
      });

      const dentistModal = document.getElementById('dentistModal');

      dentistModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;

        // clear the old values and the old validation messages
        dentistForm.reset();
        dentistForm.classList.remove('was-validated');

        if (button.dataset.id) {
          document.getElementById('dentistTitle').textContent = 'Edit dentist';
          document.getElementById('dentistSubmit').textContent = 'Save changes';
          document.getElementById('m_id').value = button.dataset.id;
          document.getElementById('m_full_name').value = button.dataset.name;
          document.getElementById('m_contact').value = button.dataset.phone;
          document.getElementById('m_email').value = button.dataset.email;
        } else {
          document.getElementById('dentistTitle').textContent = 'Add dentist';
          document.getElementById('dentistSubmit').textContent = 'Add dentist';
          document.getElementById('m_id').value = '';
        }
      });
    </script>
  <?php endif; ?>
</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>