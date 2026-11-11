<?php include VIEW_PATH . '/layouts/header.php'; ?>
<main class="container-xxl px-4 py-5">

  <section class="text-center mx-auto mb-5" style="max-width: 640px;">
    <h1 class="display-5 fw-bold mb-3">Dental Clinic</h1>
    <p class="lead text-muted mb-4">
      Book your dental appointment online, with no account needed,
      and follow your place in the queue on the day.
    </p>
    <a href="<?= BASE_URL ?>/index.php" class="btn btn-primary btn-lg">Book appointment</a>
  </section>

  <section>
    <h2 class="h4 fw-bold text-center mb-4">How it works</h2>
    <div class="row g-4">

      <div class="col-md-4">
        <div class="clinic-card text-center h-100">
          <div class="display-6 mb-2"><i class="bi bi-calendar-check"></i></div>
          <h3 class="h5 fw-bold">1. Choose a slot</h3>
          <p class="text-muted mb-0">Pick a date, a session and an available time.</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="clinic-card text-center h-100">
          <div class="display-6 mb-2"><i class="bi bi-envelope-check"></i></div>
          <h3 class="h5 fw-bold">2. Confirm by email</h3>
          <p class="text-muted mb-0">Enter your details and confirm. You receive a personal booking link.</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="clinic-card text-center h-100">
          <div class="display-6 mb-2"><i class="bi bi-people"></i></div>
          <h3 class="h5 fw-bold">3. Follow the queue</h3>
          <p class="text-muted mb-0">On the day, use your link to see your position and the dentist's status.</p>
        </div>
      </div>

    </div>
  </section>

</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>