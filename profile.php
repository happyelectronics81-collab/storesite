<?php
require_once __DIR__ . '/includes/bootstrap.php';
requireLogin();

$user = currentUser();
$pageTitle = pageTitle('Profile');
$currentPage = 'profile';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $action = $_POST['action'] ?? 'profile';
    if ($action === 'profile') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        if ($name && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $check = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
            $check->execute([$email, currentUserId()]);
            if ($check->fetch()) {
                flash('danger', 'Email already in use.');
            } else {
                $pdo->prepare('UPDATE users SET name = ?, email = ? WHERE id = ?')->execute([$name, $email, currentUserId()]);
                flash('success', 'Profile updated.');
            }
        }
    } elseif ($action === 'password') {
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $stmt = $pdo->prepare('SELECT password FROM users WHERE id = ?');
        $stmt->execute([currentUserId()]);
        $hash = $stmt->fetchColumn();
        if (!password_verify($current, $hash)) {
            flash('danger', 'Current password incorrect.');
        } elseif ($new !== $confirm || strlen($new) < 6) {
            flash('danger', 'New passwords must match (min 6 chars).');
        } else {
            $pdo->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), currentUserId()]);
            flash('success', 'Password changed.');
        }
    }
    redirect(APP_URL . '/profile.php');
}

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([currentUserId()]);
$user = $stmt->fetch();

require __DIR__ . '/includes/header.php';
?>

<div class="container page-content-mobile py-4">
  <div class="row g-4">
    <div class="col-lg-3 d-none d-lg-block">
      <div class="dashboard-sidebar p-3">
        <nav class="nav flex-column gap-1">
          <a class="nav-link active" href="<?= APP_URL ?>/profile.php"><i class="fas fa-user me-2"></i>Profile</a>
          <a class="nav-link" href="<?= APP_URL ?>/orders.php"><i class="fas fa-download me-2"></i>Orders</a>
          <a class="nav-link" href="<?= APP_URL ?>/cart.php"><i class="fas fa-cart-shopping me-2"></i>Cart</a>
        </nav>
      </div>
    </div>
    <div class="col-lg-9">
      <h1 class="h3 fw-bold mb-4">My Profile</h1>
      <div class="card shadow-sm mb-4">
        <div class="card-body">
          <h5 class="card-title">Account Details</h5>
          <form method="post">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="profile">
            <div data-mdb-input-init class="form-outline mb-3">
              <input type="text" name="name" class="form-control" value="<?= e($user['name']) ?>" required>
              <label class="form-label">Name</label>
            </div>
            <div data-mdb-input-init class="form-outline mb-3">
              <input type="email" name="email" class="form-control" value="<?= e($user['email']) ?>" required>
              <label class="form-label">Email</label>
            </div>
            <button type="submit" class="btn btn-primary btn-touch">Save Changes</button>
          </form>
        </div>
      </div>
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Change Password</h5>
          <form method="post">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="password">
            <div data-mdb-input-init class="form-outline mb-3">
              <input type="password" name="current_password" class="form-control" required>
              <label class="form-label">Current Password</label>
            </div>
            <div data-mdb-input-init class="form-outline mb-3">
              <input type="password" name="new_password" class="form-control" required minlength="6">
              <label class="form-label">New Password</label>
            </div>
            <div data-mdb-input-init class="form-outline mb-3">
              <input type="password" name="confirm_password" class="form-control" required>
              <label class="form-label">Confirm New Password</label>
            </div>
            <button type="submit" class="btn btn-outline-primary btn-touch">Update Password</button>
          </form>
        </div>
      </div>
      <div class="mt-3 d-lg-none">
        <a href="<?= APP_URL ?>/orders.php" class="btn btn-outline-primary w-100 btn-touch mb-2">My Orders</a>
        <a href="<?= APP_URL ?>/logout.php" class="btn btn-outline-danger w-100 btn-touch">Logout</a>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
