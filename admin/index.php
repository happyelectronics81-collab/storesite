<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$adminPage = 'dashboard';
$adminTitle = 'Dashboard';

$stats = [
    'users' => (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'products' => (int)$pdo->query("SELECT COUNT(*) FROM products WHERE status='active'")->fetchColumn(),
    'orders' => (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE payment_status='paid'")->fetchColumn(),
    'revenue' => (float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE payment_status='paid'")->fetchColumn(),
];

$recentOrders = $pdo->query("SELECT o.*, u.name, u.email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 8")->fetchAll();
$topProducts = $pdo->query("SELECT p.title, COUNT(oi.id) as sales FROM order_items oi JOIN products p ON oi.product_id = p.id JOIN orders o ON oi.order_id = o.id WHERE o.payment_status='paid' GROUP BY p.id ORDER BY sales DESC LIMIT 5")->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<h1 class="h3 mb-4">Dashboard</h1>
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="card admin-stat-card shadow-sm"><div class="card-body"><div class="text-muted small">Users</div><div class="h3 mb-0"><?= $stats['users'] ?></div></div></div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card admin-stat-card shadow-sm"><div class="card-body"><div class="text-muted small">Products</div><div class="h3 mb-0"><?= $stats['products'] ?></div></div></div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card admin-stat-card shadow-sm"><div class="card-body"><div class="text-muted small">Orders</div><div class="h3 mb-0"><?= $stats['orders'] ?></div></div></div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card admin-stat-card shadow-sm"><div class="card-body"><div class="text-muted small">Revenue</div><div class="h3 mb-0"><?= formatPrice($stats['revenue']) ?></div></div></div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-header d-flex justify-content-between"><strong>Recent Orders</strong><a href="orders.php">View all</a></div>
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($recentOrders as $o): ?>
            <tr>
              <td><?= e($o['order_number']) ?></td>
              <td><?= e($o['name']) ?></td>
              <td><?= formatPrice((float)$o['total']) ?></td>
              <td><span class="badge bg-<?= $o['payment_status'] === 'paid' ? 'success' : 'warning' ?>"><?= e($o['payment_status']) ?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card shadow-sm">
      <div class="card-header"><strong>Top Selling</strong></div>
      <ul class="list-group list-group-flush">
        <?php foreach ($topProducts as $p): ?>
        <li class="list-group-item d-flex justify-content-between"><span><?= e($p['title']) ?></span><span class="badge bg-primary"><?= (int)$p['sales'] ?></span></li>
        <?php endforeach; ?>
        <?php if (empty($topProducts)): ?><li class="list-group-item text-muted">No sales yet</li><?php endif; ?>
      </ul>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
