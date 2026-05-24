<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (currentUser()) redirect(APP_URL . '/index.php');

$pageTitle = pageTitle('Sign Up');
$currentPage = 'profile';
$showFooter = false;
$bodyClass = 'auth-layout';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['password_confirm'] ?? '';

    if (strlen($name) < 2) {
        flash('danger', 'Name is required.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('danger', 'Valid email required.');
    } elseif (strlen($password) < 6) {
        flash('danger', 'Password must be at least 6 characters.');
    } elseif ($password !== $confirm) {
        flash('danger', 'Passwords do not match.');
    } else {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            flash('danger', 'Email already registered.');
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)')->execute([$name, $email, $hash]);
            loginUser((int)$pdo->lastInsertId());
            flash('success', 'Account created successfully!');
            redirect(APP_URL . '/index.php');
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<div class="auth-page">
  <div class="container">
    <div class="auth-shell fade-in-up">
      <div class="auth-card">
        <div class="auth-logo"><i class="fas fa-bolt"></i></div>
        <h1 class="h3 fw-bold text-center mb-1 font-display">Join ohhyess</h1>
        <p class="text-center text-muted mb-4">Start buying premium digital products today</p>
        <form method="post">
          <?= csrfField() ?>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Full Name</label>
            <input type="text" name="name" class="form-control form-control-lg" required value="<?= e($_POST['name'] ?? '') ?>" placeholder="Your name">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Email</label>
            <input type="email" name="email" class="form-control form-control-lg" required value="<?= e($_POST['email'] ?? '') ?>" placeholder="you@email.com">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Password</label>
            <input type="password" name="password" class="form-control form-control-lg" required minlength="6" placeholder="Min 6 characters">
          </div>
          <div class="mb-4">
            <label class="form-label small fw-semibold">Confirm Password</label>
            <input type="password" name="password_confirm" class="form-control form-control-lg" required placeholder="Repeat password">
          </div>
          <button type="submit" class="btn btn-ohy-primary btn-touch w-100 mb-3">Create Account</button>
          <p class="text-center mb-0 small text-muted">Have an account? <a href="<?= APP_URL ?>/login.php" class="fw-semibold">Sign in</a></p>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
