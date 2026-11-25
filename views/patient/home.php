<?php include VIEW_PATH . '/layouts/header.php'; ?>
<main>

  <!-- Hero section -->
  <section style="background: linear-gradient(135deg, #E3F1F2, #F5F8F9);">
    <div class="container-xxl px-4 py-5">
      <div class="row align-items-center g-5 py-lg-4">

        <div class="col-lg-6">
          <span class="badge rounded-pill px-3 py-2 mb-3" style="background:#0E7C86;">
            <i class="bi bi-shield-check"></i> No account needed
          </span>
          <h1 class="display-4 fw-bold mb-3" style="color:#0A3F44;">
            Book online.<br>Know your turn.
          </h1>
          <p class="lead text-muted mb-4">
            Choose a time that suits you, book in a minute, and follow your place
            in the queue on the day. No phone calls, no waiting in the dark.
          </p>
          <div class="d-flex flex-wrap gap-3">
            <a href="<?= BASE_URL ?>/index.php" class="btn btn-primary btn-lg px-4">
              <i class="bi bi-calendar-plus"></i> Book appointment
            </a>
            <a href="#how-it-works" class="btn btn-outline-secondary btn-lg px-4">How it works</a>
          </div>
        </div>

        <!-- Check availability -->
        <div class="col-lg-5 offset-lg-1">
          <div id="availability" class="rounded-4 shadow-lg p-4 bg-white">
            <h2 class="h5 fw-bold mb-3" style="color:#0A3F44;">Check availability</h2>

            <form method="get" action="home.php#availability" class="d-flex gap-2 mb-3">
              <input type="date" name="date" class="form-control"
                min="<?= date('Y-m-d') ?>"
                value="<?= htmlspecialchars($date) ?>" required>
              <button type="submit" class="btn btn-primary flex-shrink-0">Check</button>
            </form>

            <?php if ($error !== ''): ?>
              <div class="alert alert-danger py-2 mb-0"><?= htmlspecialchars($error) ?></div>

            <?php elseif ($date !== '' && empty($slotsBySession)): ?>
              <div class="alert alert-secondary py-2 mb-0">No availability on this date.</div>

            <?php elseif ($date !== ''): ?>
              <?php foreach ($slotsBySession as $session => $times): ?>
                <div class="fw-semibold small text-muted mt-3 mb-2">
                  <?= htmlspecialchars($session) ?>
                </div>
                <div class="d-flex flex-wrap gap-2">
                  <?php foreach ($times as $t): ?>
                    <a href="<?= BASE_URL ?>/index.php?date=<?= urlencode($date) ?>&time=<?= urlencode($t) ?>"
                      class="btn btn-outline-primary btn-sm">
                      <?= htmlspecialchars($t) ?>
                    </a>
                  <?php endforeach; ?>
                </div>
              <?php endforeach; ?>

            <?php else: ?>
              <p class="text-muted small mb-0">Pick a date to see the free times.</p>
            <?php endif; ?>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Quick highlights -->
  <section class="container-xxl px-4 py-4">
    <div class="row g-3 text-center">
      <div class="col-md-4">
        <i class="bi bi-lightning-charge fs-3" style="color:#E07B39;"></i>
        <div class="fw-semibold">Book in minutes</div>
      </div>
      <div class="col-md-4">
        <i class="bi bi-broadcast fs-3" style="color:#E07B39;"></i>
        <div class="fw-semibold">Follow your queue live</div>
      </div>
      <div class="col-md-4">
        <i class="bi bi-person-check fs-3" style="color:#E07B39;"></i>
        <div class="fw-semibold">One dedicated dentist</div>
      </div>
    </div>
  </section>

  <!-- How it works -->
  <section id="how-it-works" class="container-xxl px-4 py-5">
    <div class="text-center mb-5">
      <h2 class="fw-bold" style="color:#0A3F44;">How it works</h2>
      <p class="text-muted mb-0">Three simple steps from booking to your turn.</p>
    </div>

    <div class="row g-4">

      <div class="col-md-4">
        <div class="clinic-card text-center h-100">
          <div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white mb-3"
            style="width:56px; height:56px; background:#0E7C86;">1</div>
          <div class="display-6 mb-2" style="color:#0E7C86;"><i class="bi bi-calendar-check"></i></div>
          <h3 class="h5 fw-bold">Choose a slot</h3>
          <p class="text-muted mb-0">Pick a date, a session and an available time.</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="clinic-card text-center h-100">
          <div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white mb-3"
            style="width:56px; height:56px; background:#0E7C86;">2</div>
          <div class="display-6 mb-2" style="color:#0E7C86;"><i class="bi bi-envelope-check"></i></div>
          <h3 class="h5 fw-bold">Confirm by email</h3>
          <p class="text-muted mb-0">Enter your details and confirm. You receive a personal booking link.</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="clinic-card text-center h-100">
          <div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white mb-3"
            style="width:56px; height:56px; background:#0E7C86;">3</div>
          <div class="display-6 mb-2" style="color:#0E7C86;"><i class="bi bi-people"></i></div>
          <h3 class="h5 fw-bold">Follow the queue</h3>
          <p class="text-muted mb-0">On the day, use your link to see your position and the dentist's status.</p>
        </div>
      </div>

    </div>
  </section>

  <!-- Why choose us -->
  <section style="background:#F5F8F9;">
    <div class="container-xxl px-4 py-5">
      <h2 class="fw-bold text-center mb-5" style="color:#0A3F44;">Why patients like it</h2>
      <div class="row g-4">

        <div class="col-sm-6 col-lg-3">
          <div class="clinic-card h-100">
            <i class="bi bi-person-x fs-2" style="color:#E07B39;"></i>
            <h3 class="h6 fw-bold mt-2">No account</h3>
            <p class="text-muted small mb-0">Book as a guest. Nothing to sign up for or remember.</p>
          </div>
        </div>

        <div class="col-sm-6 col-lg-3">
          <div class="clinic-card h-100">
            <i class="bi bi-eye fs-2" style="color:#E07B39;"></i>
            <h3 class="h6 fw-bold mt-2">See the queue</h3>
            <p class="text-muted small mb-0">Know your position and the current number being served.</p>
          </div>
        </div>

        <div class="col-sm-6 col-lg-3">
          <div class="clinic-card h-100">
            <i class="bi bi-bell fs-2" style="color:#E07B39;"></i>
            <h3 class="h6 fw-bold mt-2">Turn alerts</h3>
            <p class="text-muted small mb-0">Get a heads-up when only a few patients are ahead of you.</p>
          </div>
        </div>

        <div class="col-sm-6 col-lg-3">
          <div class="clinic-card h-100">
            <i class="bi bi-calendar-x fs-2" style="color:#E07B39;"></i>
            <h3 class="h6 fw-bold mt-2">Easy changes</h3>
            <p class="text-muted small mb-0">Cancel from your booking link if your plans change.</p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Closing call to action -->
  <section class="container-xxl px-4 py-5">
    <div class="rounded-4 text-center text-white p-5"
      style="background: linear-gradient(135deg, #0A5D65, #0E7C86);">
      <h2 class="fw-bold mb-2">Ready to book your visit?</h2>
      <p class="mb-4 opacity-75">It takes about a minute, and no account is needed.</p>
      <a href="<?= BASE_URL ?>/index.php" class="btn btn-light btn-lg px-4">
        <i class="bi bi-calendar-plus"></i> Book appointment
      </a>
    </div>
  </section>

</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>