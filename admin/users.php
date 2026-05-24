<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$adminPage = 'users';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $userId = (int)($_POST['user_id'] ?? 0);
    $blocked = (int)($_POST['is_blocked'] ?? 0);
    $pdo->prepare('UPDATE users SET is_blocked = ? WHERE id = ?')->execute([$blocked, $userId]);
    flash('success', $blocked ? 'User blocked.' : 'User unblocked.');
    redirect(APP_URL . '/admin/users.php');
}

$users = $pdo->query("SELECT u.*, (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id AND o.payment_status='paid') as order_count FROM users u ORDER BY u.created_at DESC")->fetchAll();

require __DIR__ . '/includes/header.php';
$adminTitle = 'Users';
?>

<h1 class="h3 mb-4">Users</h1>
<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead><tr><th>Name</th><th>Email</th><th>Orders</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
          <td><?= e($u['name']) ?></td>
          <td><?= e($u['email']) ?></td>
          <td><?= (int)$u['order_count'] ?></td>
          <td><?= $u['is_blocked'] ? '<span class="badge bg-danger">Blocked</span>' : '<span class="badge bg-success">Active</span>' ?></td>
          <td><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
          <td>
            <a href="user-orders.php?id=<?= (int)$u['id'] ?>" class="btn btn-sm btn-outline-primary">Purchases</a>
            <form method="post" class="d-inline">
              <?= csrfField() ?>
              <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
              <input type="hidden" name="is_blocked" value="<?= $u['is_blocked'] ? 0 : 1 ?>">
              <button class="btn btn-sm btn-outline-<?= $u['is_blocked'] ? 'success' : 'danger' ?>"><?= $u['is_blocked'] ? 'Unblock' : 'Block' ?></button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
