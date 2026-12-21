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

            <?php if ($appointment['raw_status'] === 'booked'): ?>
        <button type="button" class="btn btn-outline-danger w-100" id="cancelStart">Cancel appointment</button>
        <p class="text-center text-muted small mt-2 mb-0">
          An OTP will be sent to your email to confirm.
        </p>
        <div id="cancelBox" class="mt-3 d-none">
          <p class="small mb-2">We emailed you a 6-digit code. Enter it to cancel.</p>
          <div class="input-group mb-2">
            <input type="text" id="cancelCode" class="form-control" inputmode="numeric" maxlength="6" placeholder="123456">
            <button type="button" class="btn btn-danger" id="cancelConfirm">Confirm cancel</button>
          </div>
          <button type="button" class="btn btn-link btn-sm p-0" id="cancelResend">Send a new code</button>
          <div id="cancelMsg" class="small mt-2"></div>
        </div>
      <?php elseif ($appointment['raw_status'] === 'cancelled'): ?>
        <div class="alert alert-secondary mb-0">This appointment has been cancelled.</div>
      <?php endif; ?>
    </div>

    <div class="col-lg-6">
      <div class="clinic-card text-center" id="queuePanel">
        <h2 class="h5 fw-bold mb-3">Queue information</h2>
        <div id="queueBody">
          <p class="text-muted mb-0">Loading...</p>
        </div>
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
  const start = document.getElementById('cancelStart');
  if (!start) return;
  const box = document.getElementById('cancelBox');
  const msg = document.getElementById('cancelMsg');
  const token = <?= json_encode($token) ?>;
  const base = <?= json_encode(BASE_URL) ?>;

  function post(file, data) {
    return fetch(base + '/' + file, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(Object.assign({ token: token }, data)),
    }).then(r => r.json().then(d => ({ ok: r.ok, data: d })));
  }

  start.addEventListener('click', () => {
    start.disabled = true;
    post('otp_request.php', {}).then(r => {
      if (r.ok) { box.classList.remove('d-none'); msg.textContent = ''; start.disabled = false; }
      else { start.disabled = false; alert(r.data.error || 'Could not send the code.'); }
    }).catch(() => { start.disabled = false; });
  });

  document.getElementById('cancelResend').addEventListener('click', () => start.click());
  
  document.getElementById('cancelConfirm').addEventListener('click', () => {
    post('otp_verify.php', { purpose: 'cancel', code: document.getElementById('cancelCode').value.trim() })
      .then(r => {
        if (r.ok) location.reload();
        else { msg.className = 'small text-danger'; msg.textContent = r.data.error || 'Could not cancel.'; }
      })
      .catch(() => { msg.className = 'small text-danger'; msg.textContent = 'Could not reach the server.'; });
  });
})();

  (function() {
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
      dentist.textContent = q.dentist_status;
      body.replaceChildren();

      if (q.state === 'completed') {
        add('p', 'mb-0', 'Your consultation is complete. Thank you for visiting.');
      } else if (q.state === 'in_consultation') {
        add('div', 'display-5 fw-bold', '#' + q.queue_number);
        add('p', 'mb-0 fw-semibold', 'It is your turn. Please go in to the dentist.');
      } else if (q.position !== null) {
        // One layout for both booked and checked-in patients
        add('div', 'text-muted', q.is_estimate ? 'Estimated position' : 'Your queue number');
        add('div', 'display-4 fw-bold', '#' + q.position);
        add('p', 'mb-0', 'Patients ahead of you: ' + q.patients_ahead + (q.is_estimate ? ' (estimated)' : ''));
        if (q.now_serving !== null) add('p', 'text-muted small mb-0', 'Now serving #' + q.now_serving);
        if (q.is_estimate) add('p', 'text-muted small mt-2 mb-0', 'This is an estimate. Your final queue number is confirmed when you check in at the clinic.');
      } else {
        add('p', 'text-muted mb-0', 'Queue information is not available for this appointment.');
      }
    }

    function refresh() {
      fetch(url, {
          cache: 'no-store'
        })
        .then(r => {
          if (!r.ok) throw new Error();
          return r.json();
        })
        .then(q => {
          render(q);
          updated.textContent = 'Updated ' + new Date().toLocaleTimeString();
        })
        .catch(() => {
          updated.textContent = 'Could not refresh. Trying again...';
        });
    }

    refresh();
    setInterval(refresh, 5000);
  })();
</script>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>