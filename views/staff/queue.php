<?php

/**
 * Variables supplied by public/staff/queue.php
 *
 * @var string $dentistName
 * @var string $queueDate
 * @var string $session
 * @var string $dentistStatus
 * @var array  $dentists
 * @var int    $dentistId
 * @var string $statusFilter
 * @var array  $nowServing
 * @var array  $queue
 * @var array  $counts
 */

include VIEW_PATH . '/layouts/header.php';
?>

<main class="container-xxl px-4 py-5">

    <!-- Page heading -->
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
        <div>
            <h1 class="h2 fw-bold mb-0">Queue management</h1>
            <p class="text-muted mb-0">
                <?= htmlspecialchars($dentistName) ?>
                &middot;
                <?= htmlspecialchars($queueDate) ?>
            </p>
        </div>

        <a href="<?= BASE_URL ?>/index.php" class="btn btn-primary text-nowrap">
            <i class="bi bi-plus-lg"></i> New booking
        </a>
    </div>
    <?php if (!empty($_SESSION['queue_message'])): ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($_SESSION['queue_message']) ?>
        </div>
        <?php unset($_SESSION['queue_message']); ?>
    <?php endif; ?>
    <!-- Queue filters -->
    <form method="GET"
        action="<?= BASE_URL ?>/staff/queue.php"
        class="clinic-card mb-4">

        <div class="row g-3 align-items-end">

            <!-- Dentist filter -->
            <div class="col-md-3">
                <label for="dentist_id" class="form-label">Dentist</label>

                <select name="dentist_id"
                    id="dentist_id"
                    class="form-select">

                    <?php foreach ($dentists as $dentist): ?>
                        <option
                            value="<?= (int) $dentist['dentist_id'] ?>"
                            <?= $dentistId === (int) $dentist['dentist_id'] ? 'selected' : '' ?>>

                            <?= htmlspecialchars($dentist['full_name']) ?>

                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <!-- Date filter -->
            <div class="col-md-3">
                <label for="date" class="form-label">Appointment date</label>

                <input type="date"
                    name="date"
                    id="date"
                    class="form-control"
                    value="<?= htmlspecialchars($_GET['date'] ?? date('Y-m-d')) ?>">
            </div>

            <!-- Session filter -->
            <div class="col-md-2">
                <label for="session" class="form-label">Session</label>

                <select name="session"
                    id="session"
                    class="form-select">

                    <option value="morning"
                        <?= $session === 'morning' ? 'selected' : '' ?>>
                        Morning
                    </option>

                    <option value="evening"
                        <?= $session === 'evening' ? 'selected' : '' ?>>
                        Evening
                    </option>

                </select>
            </div>

            <!-- Status filter -->
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>

                <select name="status"
                    id="status"
                    class="form-select">

                    <option value="all"
                        <?= $statusFilter === 'all' ? 'selected' : '' ?>>
                        All
                    </option>

                    <option value="booked"
                        <?= $statusFilter === 'booked' ? 'selected' : '' ?>>
                        Booked
                    </option>

                    <option value="checked_in"
                        <?= $statusFilter === 'checked_in' ? 'selected' : '' ?>>
                        Checked in
                    </option>

                    <option value="in_consultation"
                        <?= $statusFilter === 'in_consultation' ? 'selected' : '' ?>>
                        In consultation
                    </option>

                    <option value="completed"
                        <?= $statusFilter === 'completed' ? 'selected' : '' ?>>
                        Completed
                    </option>

                </select>
            </div>

            <!-- Apply filters -->
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel"></i> Apply filters
                </button>
            </div>

        </div>
    </form>

    <!-- Dentist status -->

<?php
$attendanceStatus = $attendanceStatus ?? 'not_arrived';

$statusButtons = [
    'arrived' => 'Arrived',
    'delayed' => 'Delayed',
    'not_available' => 'Not Available'
];
?>

<div class="d-flex flex-wrap gap-2">
    <?php foreach ($statusButtons as $value => $label): ?>
        <form method="POST"
              action="<?= BASE_URL ?>/staff/update_dentist_status.php">

            <input type="hidden" name="dentist_id"
                   value="<?= (int) $dentistId ?>">

            <input type="hidden" name="date"
                   value="<?= htmlspecialchars($_GET['date'] ?? date('Y-m-d')) ?>">

            <input type="hidden" name="session"
                   value="<?= htmlspecialchars($session) ?>">

            <input type="hidden" name="status_filter"
                   value="<?= htmlspecialchars($statusFilter) ?>">

            <input type="hidden" name="attendance_status"
                   value="<?= htmlspecialchars($value) ?>">

            <button type="submit"
                    class="btn <?= $attendanceStatus === $value
                        ? 'btn-primary'
                        : 'btn-outline-primary' ?>">
                <?= htmlspecialchars($label) ?>
            </button>
        </form>
    <?php endforeach; ?>
</div>

    <div class="d-flex flex-wrap align-items-center gap-2 mb-4">

        <span class="fw-semibold me-1">Dentist status</span>

        <button type="button"
            class="btn btn-sm rounded-pill <?= $dentistStatus === 'arrived' ? 'btn-primary' : 'btn-outline-secondary' ?>"
            disabled>
            Arrived
        </button>

        <button type="button"
            class="btn btn-sm rounded-pill <?= $dentistStatus === 'delayed' ? 'btn-primary' : 'btn-outline-secondary' ?>"
            disabled>
            Delayed
        </button>

        <button type="button"
            class="btn btn-sm rounded-pill <?= $dentistStatus === 'not_available' ? 'btn-primary' : 'btn-outline-secondary' ?>"
            disabled>
            Not available
        </button>

    </div>

    <div class="row g-4">

        <!-- Queue table -->
        <div class="col-lg-8">

            <div class="clinic-card p-0 overflow-hidden">

                <div class="table-responsive">

                    <table class="table align-middle mb-0" id="queueTable">

                        <thead>
                            <tr>
                                <th style="width: 40px;">
                                    <input type="checkbox"
                                        class="form-check-input"
                                        id="selectAll"
                                        aria-label="Select all">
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
                                    <td colspan="6"
                                        class="text-center text-muted py-4">
                                        No appointments found for the selected filters.
                                    </td>
                                </tr>

                            <?php else: ?>

                                <?php foreach ($queue as $row): ?>

                                    <?php
                                    $statusLabels = [
                                        'in_consultation' => [
                                            'In consultation',
                                            'text-bg-primary'
                                        ],
                                        'checked_in' => [
                                            'Checked in',
                                            'text-bg-success'
                                        ],
                                        'booked' => [
                                            'Booked',
                                            'text-bg-secondary'
                                        ],
                                        'completed' => [
                                            'Completed',
                                            'text-bg-dark'
                                        ]
                                    ];

                                    [$label, $class] = $statusLabels[$row['status']]
                                        ?? [
                                            ucfirst(str_replace('_', ' ', $row['status'])),
                                            'text-bg-secondary'
                                        ];
                                    ?>

                                    <tr>

                                        <td>
                                            <input
                                                type="checkbox"
                                                class="form-check-input row-check"
                                                name="appointment_ids[]"
                                                form="checkInForm"
                                                value="<?= (int)$row['appointment_id'] ?>"
                                                aria-label="Select appointment"
                                                <?= $row['status'] !== 'booked' ? 'disabled' : '' ?>>
                                        </td>

                                        <td class="fw-bold">
                                            <?= htmlspecialchars($row['no']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['patient']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['time']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['checkin']) ?>
                                        </td>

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

        <!-- Queue summary and actions -->
        <div class="col-lg-4">

            <!-- Now serving -->
            <div class="clinic-card text-center mb-3">

                <div class="text-muted text-uppercase small">
                    Now serving
                </div>

                <div class="display-3 fw-bold">
                    <?= htmlspecialchars($nowServing['no']) ?>
                </div>

                <div>
                    <?= htmlspecialchars($nowServing['patient']) ?>
                </div>

            </div>

            <!-- Queue actions -->
            <div class="d-grid gap-2 mb-3">

                <form method="POST" action="<?= BASE_URL ?>/staff/call_next.php">
                    <input type="hidden" name="dentist_id"
                        value="<?= (int)$dentistId ?>">

                    <input type="hidden" name="date"
                        value="<?= htmlspecialchars($_GET['date'] ?? date('Y-m-d')) ?>">

                    <input type="hidden" name="session"
                        value="<?= htmlspecialchars($session) ?>">

                    <input type="hidden" name="status"
                        value="<?= htmlspecialchars($statusFilter) ?>">

                    <button type="submit" class="btn btn-primary w-100">
                        Call next
                    </button>
                </form>

                <form id="checkInForm"
                    method="POST"
                    action="<?= BASE_URL ?>/staff/check_in.php">

                    <input type="hidden" name="dentist_id"
                        value="<?= (int)$dentistId ?>">

                    <input type="hidden" name="date"
                        value="<?= htmlspecialchars($_GET['date'] ?? date('Y-m-d')) ?>">

                    <input type="hidden" name="session"
                        value="<?= htmlspecialchars($session) ?>">

                    <input type="hidden" name="status"
                        value="<?= htmlspecialchars($statusFilter) ?>">
                </form>
                <button type="submit" form="checkInForm"
                    class="btn btn-outline-primary">
                    Check in selected
                </button>

            </div>

            <!-- Summary cards -->
            <div class="clinic-card">

                <div class="d-flex justify-content-between text-center">

                    <div>
                        <div class="text-muted small">Waiting</div>

                        <div class="h4 fw-bold mb-0">
                            <?= (int) $counts['waiting'] ?>
                        </div>
                    </div>

                    <div>
                        <div class="text-muted small">Booked</div>

                        <div class="h4 fw-bold mb-0">
                            <?= (int) $counts['booked'] ?>
                        </div>
                    </div>

                    <div>
                        <div class="text-muted small">Done</div>

                        <div class="h4 fw-bold mb-0">
                            <?= (int) $counts['done'] ?>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

</main>

<script>
    // Select-all checkbox and row highlighting
    const selectAllBox = document.getElementById('selectAll');
    const rowBoxes = document.querySelectorAll('.row-check');

    // Highlight selected rows
    function highlightRow(box) {
        const row = box.closest('tr');

        if (box.checked) {
            row.classList.add('table-active');
        } else {
            row.classList.remove('table-active');
        }
    }

    // Check whether all rows are selected
    function allRowsTicked() {
        return rowBoxes.length > 0 &&
            Array.from(rowBoxes).every(box => box.checked);
    }

    // Select or deselect all rows
    selectAllBox.addEventListener('change', function() {
        rowBoxes.forEach(box => {
            box.checked = selectAllBox.checked;
            highlightRow(box);
        });
    });

    // Handle individual row selection
    rowBoxes.forEach(box => {
        box.addEventListener('change', function() {
            highlightRow(box);
            selectAllBox.checked = allRowsTicked();
        });
    });
</script>

<?php include VIEW_PATH . '/layouts/footer.php'; ?>