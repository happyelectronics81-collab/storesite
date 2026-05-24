<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = pageTitle('Forgot Password');
$currentPage = 'profile';
$showFooter = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $email = trim($_POST['email'] ?? '');
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user) {
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $pdo->prepare('UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?')
            ->execute([$token, $expires, $user['id']]);
        $resetLink = APP_URL . '/reset-password.php?token=' . $token;
        // In production: send email. For demo, show link in flash (remove in production)
        flash('success', 'Reset link generated. Use this link: ' . $resetLink);
    } else {
        flash('info', 'If that email exists, a reset link was sent.');
    }
}

require __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow">
        <div class="card-body p-4">
          <h1 class="h4 fw-bold mb-4">Forgot Password</h1>
          <form method="post">
            <?= csrfField() ?>
            <div data-mdb-input-init class="form-outline mb-4">
              <input type="email" name="email" class="form-control" required>
              <label class="form-label">Email address</label>
            </div>
            <button type="submit" class="btn btn-primary btn-touch w-100">Send Reset Link</button>
          </form>
          <a href="<?= APP_URL ?>/login.php" class="d-block text-center mt-3">Back to login</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
