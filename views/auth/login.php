<?php $pageTitle = 'Staff & Admin Login'; include VIEW_PATH . '/layouts/header.php'; ?>
<main class="container-xxl px-4 py-5">
  <div class="mx-auto" style="max-width: 440px;">

<div class="text-center mb-4">
  <h1 class="h2 fw-bold mb-1">Login</h1>
  <p class="text-muted mb-0">Sign in with your staff or admin account.</p>
</div>

    <div class="clinic-card">

      <?php if (!empty($loginFailed)): ?>
        <div id="loginError" class="alert alert-danger" role="alert">
          <i class="bi bi-exclamation-circle-fill"></i> Invalid username or password.
        </div>
      <?php endif; ?>

      <div id="loginSuccess" class="alert alert-success d-none" role="alert">
        <i class="bi bi-check-circle-fill"></i> All details are valid.
      </div>

      <form id="loginForm" action="" method="post" novalidate>

        <div class="mb-3">
          <label class="form-label" for="username">Username <span class="text-danger">*</span></label>
          <input type="text" id="username" name="username" class="form-control"
                 placeholder="Enter your username" required minlength="3" maxlength="50"
                 autocomplete="username"
                 value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
          <div class="invalid-feedback">Enter your username (at least 3 characters).</div>
        </div>

        <div class="mb-4">
          <label class="form-label" for="password">Password <span class="text-danger">*</span></label>
          <div class="input-group has-validation">
            <input type="password" id="password" name="password" class="form-control"
                   placeholder="Enter your password" required maxlength="100"
                   autocomplete="current-password">
            <button class="btn-toggle" type="button" id="togglePassword" aria-label="Show password">
              <i class="bi bi-eye" id="togglePasswordIcon"></i>
            </button>
            <div class="invalid-feedback">Enter your password.</div>
          </div>
        </div>

        <button class="btn btn-primary btn-confirm w-100" type="submit">Log in</button>
      </form>
    </div>

    <p class="text-center text-muted small mt-3 mb-0">
      Forgot your password? Please contact the clinic administrator.
    </p>
  </div>
</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>