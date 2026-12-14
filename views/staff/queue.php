
<?php
include VIEW_PATH . '/layouts/header.php';
?>

<main class="container-xxl px-4 py-5">

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
        <div>
            <h1 class="h2 fw-bold mb-0">Queue management</h1>
            <p class="text-muted mb-0">
                <?= htmlspecialchars($dentistName) ?>
                &middot; <?= htmlspecialchars($queueDate) ?>
            </p>
        </div>

        <a href="<?= BASE_URL ?>/index.php" class="btn btn-primary text-nowrap">
            <i class="bi bi-plus-lg"></i> New booking
        </a>
    </div>

    <!-- Queue filters -->
    <form method="GET" action="<?= BASE_URL ?>/staff/queue.php"
          class="clinic-card mb-4">

        <div class="row g-3 align-items-end">

            <div class="col-md-3">
                <label class="form-label fw-semibold">Dentist</label>
                <select name="dentist_id" class="form-select">
                    <option value="">All dentists</option>
                    <?php foreach ($dentists as $dentist): ?>
                        <option value="<?= (int)$dentist['dentist_id'] ?>"
                            <?= (string)$selectedDentist === (string)$dentist['dentist_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dentist['full_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Date</label>
                <input type="date" name="date" class="form-control"
                       value="<?= htmlspecialchars($selectedDate) ?>">
            </div>

            <div class="col-md-2">
                <label class="form-label fw-semibold">Session</label>
                <select name="session" class="form-select">
                    <option value="all" <?= $selectedSession === 'all' ? 'selected' : '' ?>>All sessions</option>
                    <option value="morning" <?= $selectedSession === 'morning' ? 'selected' : '' ?>>Morning</option>
                    <option value="evening" <?= $selectedSession === 'evening' ? 'selected' : '' ?>>Evening</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="all" <?= $selectedStatus === 'all' ? 'selected' : '' ?>>All statuses</option>
                    <option value="booked" <?= $selectedStatus === 'booked' ? 'selected' : '' ?>>Booked</option>
                    <option value="checked_in" <?= $selectedStatus === 'checked_in' ? 'selected' : '' ?>>Checked in</option>
                    <option value="called" <?= $selectedStatus === 'called' ? 'selected' : '' ?>>Called</option>
                    <option value="in_consultation" <?= $selectedStatus === 'in_consultation' ? 'selected' : '' ?>>In consultation</option>
                    <option value="completed" <?= $selectedStatus === 'completed' ? 'selected' : '' ?>>Completed</option>
                </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    Filter
                </button>
                <a href="<?= BASE_URL ?>/staff/queue.php"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>

        </div>
    </form>

    <!-- Existing dentist status section -->
    <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
        <span class="fw-semibold me-1">Dentist status</span>

        <button type="button"
            class="btn btn-sm rounded-pill <?= $dentistStatus === 'arrived' ? 'btn-primary' : 'btn-outline-secondary' ?>"
            disabled>Arrived</button>

        <button type="button"
            class="btn btn-sm rounded-pill <?= $dentistStatus === 'delayed' ? 'btn-primary' : 'btn-outline-secondary' ?>"
            disabled>Delayed</button>

        <button type="button"
            class="btn btn-sm rounded-pill <?= $dentistStatus === 'not_available' ? 'btn-primary' : 'btn-outline-secondary' ?>"
            disabled>Not available</button>
    </div>

    <div class="row g-4">

        <div class="col-lg-8">
            <div class="clinic-card p-0 overflow-hidden">
                <div class="table-responsive">
                    <table class="table align-middle mb-0" id="queueTable">
                        <thead>
                            <tr>
                                <th style="width: 40px;">
                                    <input type="checkbox" class="form-check-input"
                                           id="selectAll" aria-label="Select all">
                                </th>
                                <th>No.</th>
                                <th>Patient</th>
                                <th>Time</th>
                                <th>Check in</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (empty($queue)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No appointments found for the selected filters.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($queue as $row): ?>
                                    <?php
                                    $statusLabels = [
                                        'in_consultation' => ['In consultation', 'text-bg-primary'],
                                        'checked_in' => ['Checked in', 'text-bg-success'],
                                        'waiting' => ['Waiting', 'text-bg-success'],
                                        'called' => ['Called', 'text-bg-info'],
                                        'booked' => ['Booked', 'text-bg-secondary'],
                                        'completed' => ['Completed', 'text-bg-dark']
                                    ];

                                    [$label, $class] = $statusLabels[$row['status']]
                                        ?? [ucfirst(str_replace('_', ' ', $row['status'])), 'text-bg-secondary'];
                                    ?>

                                    <tr>
                                        <td>
                                            <input type="checkbox"
                                                class="form-check-input row-check"
                                                value="<?= (int)$row['appointment_id'] ?>"
                                                aria-label="Select row">
                                        </td>
                                        <td class="fw-bold">
                                            <?= htmlspecialchars($row['no']) ?>
                                        </td>
                                        <td><?= htmlspecialchars($row['patient']) ?></td>
                                        <td><?= htmlspecialchars($row['time']) ?></td>
                                        <td><?= htmlspecialchars($row['checkin']) ?></td>
                                        <td>
                                            <span class="badge rounded-pill <?= $class ?>">
                                                <?= htmlspecialchars($label) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">

            <div class="clinic-card text-center mb-3">
                <div class="text-muted text-uppercase small">Now serving</div>
                <div class="display-3 fw-bold">
                    <?= htmlspecialchars($nowServing['no']) ?>
                </div>
                <div><?= htmlspecialchars($nowServing['patient']) ?></div>
            </div>

            <div class="d-grid gap-2 mb-3">
                <button type="button" class="btn btn-primary" disabled>
                    Call next
                </button>
                <button type="button" class="btn btn-outline-primary" disabled>
                    Check in selected
                </button>
            </div>

            <div class="clinic-card">
                <div class="d-flex justify-content-between text-center">
                    <div>
                        <div class="text-muted small">Waiting</div>
                        <div class="h4 fw-bold mb-0">
                            <?= (int)$counts['waiting'] ?>
                        </div>
                    </div>

                    <div>
                        <div class="text-muted small">Booked</div>
                        <div class="h4 fw-bold mb-0">
                            <?= (int)$counts['booked'] ?>
                        </div>
                    </div>

                    <div>
                        <div class="text-muted small">Done</div>
                        <div class="h4 fw-bold mb-0">
                            <?= (int)$counts['done'] ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<script>
    const selectAllBox = document.getElementById('selectAll');
    const rowBoxes = document.querySelectorAll('.row-check');

    function highlightRow(box) {
        const row = box.closest('tr');

        if (box.checked) {
            row.classList.add('table-active');
        } else {
            row.classList.remove('table-active');
        }
    }

    function allRowsTicked() {
        return rowBoxes.length > 0 &&
            Array.from(rowBoxes).every(box => box.checked);
    }

    selectAllBox.addEventListener('change', function () {
        rowBoxes.forEach(box => {
            box.checked = selectAllBox.checked;
            highlightRow(box);
        });
    });

    rowBoxes.forEach(box => {
        box.addEventListener('change', function () {
            highlightRow(box);
            selectAllBox.checked = allRowsTicked();
        });
    });
</script>

<?php include VIEW_PATH . '/layouts/footer.php'; ?>
