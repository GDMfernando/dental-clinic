<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

requireLogin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (strlen($password) < 8 || strlen($password) > 100) {
        $error = 'Password must be 8 to 100 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $stmt = $pdo->prepare(
            'UPDATE users SET password_hash = ?, must_change_password = 0 WHERE user_id = ?'
        );
        $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $_SESSION['user_id']]);

        $_SESSION['must_change'] = false;
        header('Location: ' . BASE_URL . '/' . ($_SESSION['role'] === 'admin' ? 'admin' : 'staff') . '/index.php');
        exit;
    }
}

$pageTitle = 'Set your password';
include VIEW_PATH . '/layouts/header.php';
?>
<main class="container-xxl px-4 py-5">
  <div class="mx-auto" style="max-width: 480px;">
    <div class="clinic-card">
      <h1 class="h4 fw-bold mb-1">Set your password</h1>
      <p class="text-muted mb-4">You logged in with a temporary password. Choose your own password to continue.</p>

      <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
      <?php endif; ?>

      <form method="post">
        <div class="mb-3">
          <label class="form-label" for="password">New password</label>
          <input type="password" id="password" name="password" class="form-control" required minlength="8">
        </div>
        <div class="mb-4">
          <label class="form-label" for="confirm_password">Confirm new password</label>
          <input type="password" id="confirm_password" name="confirm_password" class="form-control" required minlength="8">
        </div>
        <button type="submit" class="btn btn-primary w-100">Save password</button>
      </form>
    </div>
  </div>
</main>
<?php include VIEW_PATH . '/layouts/footer.php'; ?>