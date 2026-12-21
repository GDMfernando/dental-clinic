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
                <div class="form-text">Weekly uses the week of this date. Monthly uses its month.</div>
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
                <div class="form-text">Choose one dentist to email their report.</div>
            </div>

            <!-- Actions -->
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" name="action" value="download"
                        class="btn btn-outline-primary flex-fill">
                    <i class="bi bi-download"></i> Download PDF
                </button>
                <button type="submit" name="action" value="email" id="emailBtn"
                        class="btn btn-primary flex-fill">
                    <i class="bi bi-envelope"></i> Email to dentist
                </button>
            </div>

        </div>
    </form>

    <!-- Help cards -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="clinic-card">
                <h2 class="h5 fw-bold">What the report includes</h2>
                <p class="text-muted mb-2">
                    Every appointment in the chosen period, with date, time, reference, patient, dentist and status.
                </p>
                <p class="text-muted mb-0">
                    The top of the PDF shows the total number of appointments and a count for each status.
                </p>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="clinic-card">
                <h2 class="h5 fw-bold">Before you email</h2>
                <p class="text-muted mb-0">
                    The dentist must have an email address saved. If the email fails, the message will say so.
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