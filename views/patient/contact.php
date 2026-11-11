<?php
/**
 * Variables supplied by public/contact.php
 * @var array $clinic
 */
include VIEW_PATH . '/layouts/header.php';
?>
<main class="container-xxl px-4 py-5">

  <div class="mb-4">
    <h1 class="h2 fw-bold mb-1">Contact us</h1>
    <p class="text-muted mb-0">Get in touch with the clinic.</p>
  </div>

  <div class="row g-4">

    <div class="col-lg-6">
      <div class="clinic-card h-100">
        <h2 class="h5 fw-bold mb-3"><?= htmlspecialchars($clinic['name']) ?></h2>

        <p class="mb-2">
          <i class="bi bi-geo-alt me-2"></i><?= htmlspecialchars($clinic['address']) ?>
        </p>
        <p class="mb-2">
          <i class="bi bi-telephone me-2"></i><?= htmlspecialchars($clinic['phone']) ?>
        </p>
        <p class="mb-0">
          <i class="bi bi-envelope me-2"></i><?= htmlspecialchars($clinic['email']) ?>
        </p>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="clinic-card h-100">
        <h2 class="h5 fw-bold mb-3">Opening hours</h2>

        <?php foreach ($clinic['hours'] as $label => $time): ?>
          <div class="d-flex justify-content-between border-bottom py-2">
            <span><?= htmlspecialchars($label) ?></span>
            <span class="fw-semibold"><?= htmlspecialchars($time) ?></span>
          </div>
        <?php endforeach; ?>

        <p class="text-muted small mt-3 mb-0">
          To book a visit, use <a href="<?= BASE_URL ?>/index.php">Book appointment</a>.
        </p>
      </div>
    </div>

  </div>

</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>