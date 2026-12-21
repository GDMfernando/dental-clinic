<?php

/**
 * Variables supplied by public/staff/report.php
 * @var array  $dentists
 * @var string $message
 */
include VIEW_PATH . '/layouts/header.php';
?>
<main class="container-xxl px-4 py-5">

    <!-- Page heading -->
    <div class="mb-4">
        <h1 class="h2 fw-bold mb-1">Reports</h1>
        <p class="text-muted mb-0">Create a daily, weekly or monthly appointment report as a PDF.</p>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-info mb-4"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <!-- Report options -->
    <form method="POST" action="<?= BASE_URL ?>/staff/report.php" class="clinic-card mb-4">
        <div class="row g-3 align-items-end">

            <!-- Period -->
            <div class="col-md-2">
                <label for="period" class="form-label">Period</label>
                <select name="period" id="period" class="form-select">
                    <?php foreach (['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly'] as $val => $label): ?>
                        <option value="<?= $val ?>" <?= $period === $val ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Date -->
            <div class="col-md-3">
                <label for="date" class="form-label">Date</label>
                <input type="date" name="date" id="date" class="form-control"
                    value="<?= htmlspecialchars($date) ?>" required>
            </div>

            <!-- Dentist -->
            <div class="col-md-3">
                <label for="dentist_id" class="form-label">Dentist</label>
                <select name="dentist_id" id="dentist_id" class="form-select">
                    <option value="0">All dentists</option>
                    <?php foreach ($dentists as $dn): ?>
                        <option value="<?= (int) $dn['dentist_id'] ?>"
                            <?= $dentistId === (int) $dn['dentist_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dn['full_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Actions -->
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" name="action" value="download"
                    class="btn btn-outline-primary flex-fill">
                    <i class="bi bi-download"></i> Download PDF
                </button>
                <button type="submit" name="action" value="email" id="emailBtn"
                    class="btn btn-primary flex-fill"
                    <?= $dentistId === 0 ? 'disabled' : '' ?>>
                    <i class="bi bi-envelope me-1"></i> Email to dentist
                </button>
            </div>

        </div>
    </form>
    <p class="text-muted small mb-4">
        Weekly uses the week of the chosen date, and monthly uses its month. Email goes to one dentist only.
    </p>

    <!-- Report information -->
    <div class="row g-3">

        <div class="col-12 col-lg-7">
            <div class="clinic-card h-100">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-file-earmark-pdf text-primary fs-4"></i>
                    <h2 class="h5 fw-bold mb-0">Report contents</h2>
                </div>

                <p class="text-muted mb-3">
                    The generated report includes appointment records
                    for the selected period.
                </p>

                <ul class="text-muted mb-0 ps-3">
                    <li class="mb-2">Appointment date and time</li>
                    <li class="mb-2">Appointment reference and patient</li>
                    <li class="mb-2">Dentist and appointment status</li>
                    <li>Total appointments and status summary</li>
                </ul>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="clinic-card h-100">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-envelope-check text-primary fs-4"></i>
                    <h2 class="h5 fw-bold mb-0">Email reports</h2>
                </div>

                <p class="text-muted mb-2">
                    Select an individual dentist to send their report
                    directly to their registered email address.
                </p>

                <p class="text-muted small mb-0">
                    Make sure the dentist's email address is saved
                    in the system.
                </p>
            </div>
        </div>

    </div>
</main>

<script>
    // Email needs one dentist, so disable the button for "All dentists"
    const dentistSelect = document.getElementById('dentist_id');
    const emailButton = document.getElementById('emailBtn');

    function toggleEmailButton() {
        emailButton.disabled = dentistSelect.value === '0';
    }

    dentistSelect.addEventListener('change', toggleEmailButton);
    toggleEmailButton();
</script>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>