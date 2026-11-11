<?php

/**
 * Variables supplied by public/staff/queue.php (sample data)
 * @var string $dentistName
 * @var string $queueDate
 * @var string $session
 * @var string $dentistStatus
 * @var array  $nowServing
 * @var array  $queue
 * @var array  $counts
 */

include VIEW_PATH . '/layouts/header.php';
?>
<main class="container-xxl px-4 py-5">

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
        <div>
            <h1 class="h2 fw-bold mb-0">Queue management</h1>
            <p class="text-muted mb-0"><?= htmlspecialchars($dentistName) ?> &middot; <?= htmlspecialchars($queueDate) ?></p>
        </div>
        <div class="d-flex gap-2">
            <select class="form-select" aria-label="Session" disabled>
                <option <?= $session === 'Morning' ? 'selected' : '' ?>>Session: Morning</option>
                <option <?= $session === 'Evening' ? 'selected' : '' ?>>Session: Evening</option>
            </select>
            <a href="<?= BASE_URL ?>/index.php" class="btn btn-primary text-nowrap">
                <i class="bi bi-plus-lg"></i> New booking
            </a>
        </div>
    </div>

    <div class="alert alert-info" role="alert">
        Sample data. The session filter and queue actions are not connected to the database yet.
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
        <span class="fw-semibold me-1">Dentist status</span>
        <button type="button" class="btn btn-sm rounded-pill <?= $dentistStatus === 'arrived' ? 'btn-primary' : 'btn-outline-secondary' ?>" disabled>Arrived</button>
        <button type="button" class="btn btn-sm rounded-pill <?= $dentistStatus === 'delayed' ? 'btn-primary' : 'btn-outline-secondary' ?>" disabled>Delayed</button>
        <button type="button" class="btn btn-sm rounded-pill <?= $dentistStatus === 'not_available' ? 'btn-primary' : 'btn-outline-secondary' ?>" disabled>Not available</button>
    </div>

    <div class="row g-4">

        <div class="col-lg-8">
            <div class="clinic-card p-0 overflow-hidden">
                <div class="table-responsive">
                    <table class="table align-middle mb-0" id="queueTable">
                        <thead>
                            <tr>
                                <th style="width: 40px;"><input type="checkbox" class="form-check-input" id="selectAll" aria-label="Select all"></th>
                                <th>No.</th>
                                <th>Patient</th>
                                <th>Time</th>
                                <th>Check in</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($queue as $row): ?>
                                <?php
                                if ($row['status'] == 'in_consultation') {
                                    $label = 'In consultation';
                                    $class = 'text-bg-primary';
                                } elseif ($row['status'] == 'checked_in') {
                                    $label = 'Checked in';
                                    $class = 'text-bg-success';
                                } elseif ($row['status'] == 'booked') {
                                    $label = 'Booked';
                                    $class = 'text-bg-secondary';
                                } else {
                                    $label = 'Completed';
                                    $class = 'text-bg-dark';
                                }
                                ?>
                                <tr>
                                    <td><input type="checkbox" class="form-check-input row-check" aria-label="Select row"></td>
                                    <td class="fw-bold"><?= htmlspecialchars($row['no']) ?></td>
                                    <td><?= htmlspecialchars($row['patient']) ?></td>
                                    <td><?= htmlspecialchars($row['time']) ?></td>
                                    <td><?= htmlspecialchars($row['checkin']) ?></td>
                                    <td><span class="badge rounded-pill <?= $class ?>"><?= $label ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="clinic-card text-center mb-3">
                <div class="text-muted text-uppercase small">Now serving</div>
                <div class="display-3 fw-bold"><?= htmlspecialchars($nowServing['no']) ?></div>
                <div><?= htmlspecialchars($nowServing['patient']) ?></div>
            </div>

            <div class="d-grid gap-2 mb-3">
                <button type="button" class="btn btn-primary" disabled>Call next</button>
                <button type="button" class="btn btn-outline-primary" disabled>Check in selected</button>
            </div>

            <div class="clinic-card">
                <div class="d-flex justify-content-between text-center">
                    <div>
                        <div class="text-muted small">Waiting</div>
                        <div class="h4 fw-bold mb-0"><?= (int) $counts['waiting'] ?></div>
                    </div>
                    <div>
                        <div class="text-muted small">Booked</div>
                        <div class="h4 fw-bold mb-0"><?= (int) $counts['booked'] ?></div>
                    </div>
                    <div>
                        <div class="text-muted small">Done</div>
                        <div class="h4 fw-bold mb-0"><?= (int) $counts['done'] ?></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</main>

<script>
  // Select-all checkbox and row highlight (browser only, nothing is saved).
  const selectAllBox = document.getElementById('selectAll');
  const rowBoxes = document.querySelectorAll('.row-check');

  // Highlight or un-highlight the row that contains a checkbox
  function highlightRow(box) {
    const row = box.closest('tr');
    if (box.checked) {
      row.classList.add('table-active');
    } else {
      row.classList.remove('table-active');
    }
  }

  // Return true when every row checkbox is ticked
  function allRowsTicked() {
    for (let i = 0; i < rowBoxes.length; i++) {
      if (!rowBoxes[i].checked) {
        return false;
      }
    }
    return true;
  }

  // Ticking the header box ticks every row
  selectAllBox.addEventListener('change', function () {
    for (let i = 0; i < rowBoxes.length; i++) {
      rowBoxes[i].checked = selectAllBox.checked;
      highlightRow(rowBoxes[i]);
    }
  });

  // Ticking a row updates its highlight and the header box
  function setupRowBox(box) {
    box.addEventListener('change', function () {
      highlightRow(box);
      selectAllBox.checked = allRowsTicked();
    });
  }

  for (let i = 0; i < rowBoxes.length; i++) {
    setupRowBox(rowBoxes[i]);
  }
</script>

<?php include VIEW_PATH . '/layouts/footer.php'; ?>