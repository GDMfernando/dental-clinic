<?php
/**
 * Variables supplied by public/appointment.php 
 * @var array  $appointment
 * @var array  $queue
 * @var string $dentistStatus
 */
include VIEW_PATH . '/layouts/header.php';
?>
<main class="container-xxl px-4 py-5">

  <div class="mb-4">
    <h1 class="h2 fw-bold mb-1">Your appointment</h1>
    <p class="text-muted mb-0">Keep this page open to follow your place in the queue.</p>
  </div>



  <div class="row g-4">

    <div class="col-lg-6">
      <div class="clinic-card mb-3">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <div class="text-muted">Booking ref</div>
            <div class="h4 fw-bold mb-0"><?= htmlspecialchars($appointment['reference']) ?></div>
          </div>
          <span class="badge rounded-pill text-bg-info"><?= htmlspecialchars($appointment['status']) ?></span>
        </div>

        <dl class="mb-0">
          <div class="d-flex justify-content-between border-bottom py-2">
            <dt class="fw-normal">Dentist</dt>
            <dd class="fw-semibold mb-0"><?= htmlspecialchars($appointment['dentist']) ?></dd>
          </div>
          <div class="d-flex justify-content-between border-bottom py-2">
            <dt class="fw-normal">Date</dt>
            <dd class="fw-semibold mb-0"><?= htmlspecialchars($appointment['date']) ?></dd>
          </div>
          <div class="d-flex justify-content-between border-bottom py-2">
            <dt class="fw-normal">Time</dt>
            <dd class="fw-semibold mb-0"><?= htmlspecialchars($appointment['time']) ?></dd>
          </div>
          <div class="d-flex justify-content-between py-2">
            <dt class="fw-normal">Status</dt>
            <dd class="fw-semibold mb-0"><?= htmlspecialchars($appointment['status']) ?></dd>
          </div>
        </dl>
      </div>

      <div class="d-grid">
        <button type="button" class="btn btn-outline-danger" disabled>Cancel appointment</button>
      </div>
      <p class="text-center text-muted small mt-2 mb-0">
        An OTP will be sent to your email to confirm.
      </p>
    </div>

 <div class="col-lg-6">
 <div class="clinic-card text-center" id="queuePanel">
  <h2 class="h5 fw-bold mb-3">Queue information</h2>
  <div id="queueBody"><p class="text-muted mb-0">Loading...</p></div>
  <hr>
  <div class="d-flex justify-content-between small">
    <span class="text-muted">Dentist status</span>
    <span class="fw-semibold" id="dentistStatus">-</span>
  </div>
  <div class="text-muted small mt-2" id="queueUpdated"></div>
</div>
</div>

  </div>

</main>
<script>
(function () {
  const url = <?= json_encode(BASE_URL . '/queue_status.php?token=' . $token) ?>;
  const body = document.getElementById('queueBody');
  const dentist = document.getElementById('dentistStatus');
  const updated = document.getElementById('queueUpdated');

  function add(tag, cls, text) {
    const el = document.createElement(tag);
    el.className = cls;
    el.textContent = text;
    body.appendChild(el);
  }

  function render(q) {
    body.replaceChildren();
    if (!q.checked_in) {
      add('p', 'text-muted mb-0', 'Your queue information will be available after you check in at the clinic.');
    } else if (q.state === 'completed') {
      add('p', 'mb-0', 'Your consultation is complete. Thank you for visiting.');
    } else if (q.state === 'in_consultation') {
      add('div', 'display-5 fw-bold', '#' + q.queue_number);
      add('p', 'mb-0 fw-semibold', 'It is your turn. Please go in to the dentist.');
    } else {
      add('div', 'text-muted', 'Your queue number');
      add('div', 'display-4 fw-bold', '#' + q.queue_number);
      add('p', 'mb-0', 'Patients ahead of you: ' + q.patients_ahead);
      if (q.now_serving !== null) add('p', 'text-muted small mb-0', 'Now serving #' + q.now_serving);
    }
    dentist.textContent = q.dentist_status;
  }

  function refresh() {
    fetch(url, { cache: 'no-store' })
      .then(r => { if (!r.ok) throw new Error(); return r.json(); })
      .then(q => { render(q); updated.textContent = 'Updated ' + new Date().toLocaleTimeString(); })
      .catch(() => { updated.textContent = 'Could not refresh. Trying again...'; });
  }

  refresh();
  setInterval(refresh, 5000);
})();
</script>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>