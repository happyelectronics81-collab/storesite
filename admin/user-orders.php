<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$adminPage = 'users';
$userId = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch();
if (!$user) redirect(APP_URL . '/admin/users.php');

$orders = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$orders->execute([$userId]);
$orders = $orders->fetchAll();

require __DIR__ . '/includes/header.php';
$adminTitle = 'User Purchases';
?>

<h1 class="h3 mb-4">Purchases: <?= e($user['name']) ?></h1>
<a href="users.php" class="btn btn-link mb-3">&larr; Back</a>
<div class="card shadow-sm">
  <table class="table mb-0">
    <thead><tr><th>Order</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
      <?php foreach ($orders as $o): ?>
      <tr>
        <td><?= e($o['order_number']) ?></td>
        <td><?= formatPrice((float)$o['total']) ?></td>
        <td><?= e($o['payment_status']) ?></td>
        <td><?= date('M j, Y', strtotime($o['created_at'])) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
