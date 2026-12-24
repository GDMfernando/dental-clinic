<?php $pageTitle = 'Book Appointment';
$activeNav = 'book';
include VIEW_PATH . '/layouts/header.php'; ?>
<main class="container-xxl px-5 py-4">
  <h1 class="fw-bold mb-1">Book your appointment</h1>
  <p class="text-muted mb-4">Choose a time, enter your details and we will email your booking link.</p>

  <div id="successAlert" class="alert alert-success d-none" role="alert"></div>
  <div id="errorAlert" class="alert alert-danger d-none" role="alert"></div>

  <div id="otpPanel" class="clinic-card mb-4 d-none" data-verify-url="<?= BASE_URL ?>/otp_verify.php">
  <h2 class="h5 fw-semibold">Confirm your booking</h2>
  <p class="text-muted">Enter the 6-digit code we emailed you.</p>
  <div class="input-group mb-2" style="max-width:360px">
    <input type="text" id="otpCode" class="form-control" inputmode="numeric" maxlength="6" placeholder="123456">
    <button type="button" class="btn btn-primary" id="otpConfirm">Confirm</button>
  </div>
  <div id="otpMsg" class="small text-danger"></div>
</div>

  <form id="bookingForm" action="#" method="post" class="row g-4" novalidate 
    data-book-url="<?= BASE_URL ?>/book_submit.php"  data-walkin="<?= in_array($_SESSION['role'] ?? '', ['staff', 'admin'], true) ? '1' : '0' ?>">

    <!-- Left card: date and slot -->
    <div class="col-lg-6">
      <div class="clinic-card h-100">
        <h2 class="h4 fw-semibold mb-3">Choose date and slot</h2>

        <div class="dentist-box d-flex align-items-center gap-3 mb-4">
          <div class="dentist-avatar">Dr</div>
          <div>
            <div class="fw-semibold"><?= htmlspecialchars($dentist['full_name'] ?? 'No dentist available') ?></div>
            <div class="small">General Dentistry</div>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label" for="date">Date</label>
          <input type="date" id="date" name="date" class="form-control"
            value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" required>
          <div class="invalid-feedback">Please choose a date today or later.</div>
        </div>

        <div class="mb-3">
          <label class="form-label" for="session">Session</label>
          <select id="session" name="session" class="form-select" required>
            <option value="morning" selected>Morning</option>
            <option value="evening">Evening</option>
          </select>
          <div class="invalid-feedback">Please choose a session.</div>
        </div>

        <div class="mb-2">Available slots</div>
        <input type="hidden" id="dentistId" value="<?= $dentistId ?>">
        <div id="slotGrid" class="slot-grid" role="radiogroup" aria-label="Available slots"
          data-url="<?= BASE_URL ?>/slots.php"></div>
        <p id="slotMessage" class="text-muted small mt-2 mb-0"></p>
        <div id="slotError" class="text-danger small mt-2 d-none">
          <i class="bi bi-exclamation-circle"></i> Please select a time slot.
        </div>

        <div class="mt-4 small">
          <span class="me-3"><span class="legend-box legend-available"></span>Available</span>
          <span class="me-3"><span class="legend-box legend-selected"></span>Selected</span>
        </div>
      </div>
    </div>

    <!-- Right card: patient details -->
    <div class="col-lg-6">
      <div class="clinic-card h-100">
        <h2 class="h4 fw-semibold mb-3">Your details</h2>

        <div class="mb-3">
          <label class="form-label" for="name">Full name <span class="text-danger">*</span></label>
          <input type="text" id="name" name="name" class="form-control" placeholder="e.g. Morgan Michael"
            required minlength="2" maxlength="80" pattern="[A-Za-z .'\-]{2,80}" autocomplete="name">
          <div class="invalid-feedback">Enter your full name (letters only, at least 2 characters).</div>
        </div>

        <div class="mb-3">
          <label class="form-label" for="phone">Phone <span class="text-danger">*</span></label>
          <input type="tel" id="phone" name="phone" class="form-control" placeholder="07XXXXXXXX"
            required pattern="07\d{8}" autocomplete="tel">
          <div class="invalid-feedback">Enter a valid mobile number, e.g. 0771234567.</div>
        </div>

        <div class="mb-3">
          <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
          <input type="email" id="email" name="email" class="form-control" placeholder="name@example.com"
            required maxlength="120" pattern="[^@\s]+@[^@\s]+\.[^@\s]+" autocomplete="email">
          <div class="invalid-feedback">Enter a valid email address, e.g. name@example.com.</div>
        </div>

        <div class="mb-4">
          <label class="form-label" for="nic">NIC</label>
          <input type="text" id="nic" name="nic" class="form-control" placeholder="NIC number"
            maxlength="12" pattern="(\d{9}[VvXx]|\d{12})">
          <div class="invalid-feedback">Enter a valid NIC: 9 digits plus V or X, or 12 digits.</div>
        </div>
        <button class="btn btn-primary btn-confirm w-100 mb-3" type="submit">Confirm booking</button>

        <p class="mb-0 text-muted small">
          After booking, you will receive a unique link to view your appointment details.
        </p>
      </div>
    </div>

  </form>
</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>