<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$adminPage = 'reports';

$period = $_GET['period'] ?? 'month';
$dateFilter = $period === 'day' ? "DATE(o.created_at) = CURDATE()" : "MONTH(o.created_at) = MONTH(CURDATE()) AND YEAR(o.created_at) = YEAR(CURDATE())";

$sales = $pdo->query("SELECT COALESCE(SUM(total),0) as revenue, COALESCE(SUM(tax_amount),0) as tax, COUNT(*) as orders 
    FROM orders o WHERE payment_status='paid' AND $dateFilter")->fetch();

$dailySales = $pdo->query("SELECT DATE(created_at) as d, SUM(total) as total, COUNT(*) as cnt FROM orders 
    WHERE payment_status='paid' AND created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) GROUP BY DATE(created_at) ORDER BY d")->fetchAll();

$topProducts = $pdo->query("SELECT p.title, SUM(oi.price) as revenue, COUNT(*) as qty FROM order_items oi 
    JOIN products p ON oi.product_id = p.id JOIN orders o ON oi.order_id = o.id 
    WHERE o.payment_status='paid' GROUP BY p.id ORDER BY qty DESC LIMIT 10")->fetchAll();

require __DIR__ . '/includes/header.php';
$adminTitle = 'Reports';
?>

<h1 class="h3 mb-4">Reports & Analytics</h1>
<div class="mb-3">
  <a href="?period=day" class="btn btn-<?= $period === 'day' ? 'primary' : 'outline-primary' ?> btn-sm">Today</a>
  <a href="?period=month" class="btn btn-<?= $period === 'month' ? 'primary' : 'outline-primary' ?> btn-sm">This Month</a>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card admin-stat-card shadow-sm"><div class="card-body"><div class="small text-muted">Revenue (<?= $period ?>)</div><div class="h4"><?= formatPrice((float)$sales['revenue']) ?></div></div></div></div>
  <div class="col-md-4"><div class="card admin-stat-card shadow-sm"><div class="card-body"><div class="small text-muted">Tax Collected</div><div class="h4"><?= formatPrice((float)$sales['tax']) ?></div></div></div></div>
  <div class="col-md-4"><div class="card admin-stat-card shadow-sm"><div class="card-body"><div class="small text-muted">Orders</div><div class="h4"><?= (int)$sales['orders'] ?></div></div></div></div>
</div>

<div class="row g-4">
  <div class="col-lg-6">
    <div class="card shadow-sm">
      <div class="card-header"><strong>Last 30 Days Sales</strong></div>
      <div class="table-responsive">
        <table class="table table-sm mb-0">
          <thead><tr><th>Date</th><th>Orders</th><th>Revenue</th></tr></thead>
          <tbody>
            <?php foreach ($dailySales as $d): ?>
            <tr><td><?= e($d['d']) ?></td><td><?= (int)$d['cnt'] ?></td><td><?= formatPrice((float)$d['total']) ?></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card shadow-sm">
      <div class="card-header"><strong>Top Selling Products</strong></div>
      <ul class="list-group list-group-flush">
        <?php foreach ($topProducts as $p): ?>
        <li class="list-group-item d-flex justify-content-between">
          <span><?= e($p['title']) ?></span>
          <span><?= (int)$p['qty'] ?> sold · <?= formatPrice((float)$p['revenue']) ?></span>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
