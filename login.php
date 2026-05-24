<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (currentUser()) redirect(APP_URL . '/index.php');

$pageTitle = pageTitle('Login');
$currentPage = 'profile';
$showFooter = false;
$bodyClass = 'auth-layout';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password']) && !$user['is_blocked']) {
        loginUser((int)$user['id']);
        $redirect = $_GET['redirect'] ?? $_POST['redirect'] ?? APP_URL . '/index.php';
        redirect($redirect);
    }
    flash('danger', 'Invalid email or password.');
}

require __DIR__ . '/includes/header.php';
?>

<div class="auth-page">
  <div class="container">
    <div class="auth-shell fade-in-up">
      <div class="auth-card">
        <div class="auth-logo"><i class="fas fa-bolt"></i></div>
        <h1 class="h3 fw-bold text-center mb-1 font-display">Welcome back</h1>
        <p class="text-center text-muted mb-4">Sign in to access your downloads</p>
        <form method="post">
          <?= csrfField() ?>
          <input type="hidden" name="redirect" value="<?= e($_GET['redirect'] ?? '') ?>">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Email</label>
            <input type="email" name="email" id="email" class="form-control form-control-lg" required placeholder="you@email.com">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Password</label>
            <input type="password" name="password" id="password" class="form-control form-control-lg" required placeholder="••••••••">
          </div>
          <div class="text-end mb-4">
            <a href="<?= APP_URL ?>/forgot-password.php" class="small fw-semibold" style="color:var(--ohy-accent-2)">Forgot password?</a>
          </div>
          <button type="submit" class="btn btn-ohy-primary btn-touch w-100 mb-3">Sign In</button>
          <p class="text-center mb-0 small text-muted">No account? <a href="<?= APP_URL ?>/register.php" class="fw-semibold">Create one</a></p>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
