<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$adminPage = 'orders';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $status = $_POST['payment_status'] ?? '';
    if (in_array($status, ['pending', 'paid', 'failed', 'refunded']) && $orderId) {
        $pdo->prepare('UPDATE orders SET payment_status = ? WHERE id = ?')->execute([$status, $orderId]);
        flash('success', 'Order status updated.');
    }
    redirect(APP_URL . '/admin/orders.php');
}

$orders = $pdo->query("SELECT o.*, u.name, u.email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC")->fetchAll();

require __DIR__ . '/includes/header.php';
$adminTitle = 'Orders';
?>

<h1 class="h3 mb-4">Orders</h1>
<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Gateway</th><th>TXN</th><th>Status</th><th>Date</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
          <td><?= e($o['order_number']) ?></td>
          <td><?= e($o['name']) ?><br><small class="text-muted"><?= e($o['email']) ?></small></td>
          <td><?= formatPrice((float)$o['total']) ?></td>
          <td><?= e($o['payment_gateway']) ?></td>
          <td><small><?= e($o['transaction_id'] ?? '-') ?></small></td>
          <td><span class="badge bg-<?= $o['payment_status'] === 'paid' ? 'success' : ($o['payment_status'] === 'refunded' ? 'info' : 'warning') ?>"><?= e($o['payment_status']) ?></span></td>
          <td><small><?= date('M j, Y', strtotime($o['created_at'])) ?></small></td>
          <td>
            <form method="post" class="d-flex gap-1">
              <?= csrfField() ?>
              <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
              <select name="payment_status" class="form-select form-select-sm" style="width:auto">
                <?php foreach (['pending','paid','failed','refunded'] as $s): ?>
                <option value="<?= $s ?>" <?= $o['payment_status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
              </select>
              <button class="btn btn-sm btn-primary">Save</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
