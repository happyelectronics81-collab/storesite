<?php
require_once __DIR__ . '/includes/bootstrap.php';

$token = $_GET['token'] ?? $_POST['token'] ?? '';
$stmt = $pdo->prepare('SELECT id FROM users WHERE reset_token = ? AND reset_expires > NOW()');
$stmt->execute([$token]);
$user = $stmt->fetch();

$pageTitle = pageTitle('Reset Password');
$showFooter = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['password_confirm'] ?? '';
    if (strlen($password) >= 6 && $password === $confirm) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $pdo->prepare('UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?')
            ->execute([$hash, $user['id']]);
        flash('success', 'Password updated. Please login.');
        redirect(APP_URL . '/login.php');
    } else {
        flash('danger', 'Passwords must match and be at least 6 characters.');
    }
}

require __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow">
        <div class="card-body p-4">
          <?php if (!$user): ?>
          <div class="alert alert-danger">Invalid or expired reset link.</div>
          <a href="<?= APP_URL ?>/forgot-password.php">Request new link</a>
          <?php else: ?>
          <h1 class="h4 fw-bold mb-4">Reset Password</h1>
          <form method="post">
            <?= csrfField() ?>
            <input type="hidden" name="token" value="<?= e($token) ?>">
            <div data-mdb-input-init class="form-outline mb-4">
              <input type="password" name="password" class="form-control" required minlength="6">
              <label class="form-label">New Password</label>
            </div>
            <div data-mdb-input-init class="form-outline mb-4">
              <input type="password" name="password_confirm" class="form-control" required>
              <label class="form-label">Confirm Password</label>
            </div>
            <button type="submit" class="btn btn-primary btn-touch w-100">Update Password</button>
          </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
