<?php
require_once __DIR__ . '/includes/bootstrap.php';
requireLogin();

$pageTitle = pageTitle('Orders & Downloads');
$currentPage = 'profile';

$stmt = $pdo->prepare("SELECT o.* FROM orders o WHERE o.user_id = ? AND o.payment_status = 'paid' ORDER BY o.created_at DESC");
$stmt->execute([currentUserId()]);
$orders = $stmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<div class="container page-content-mobile py-4">
  <h1 class="h3 fw-bold mb-4">Orders & Downloads</h1>

  <?php if (empty($orders)): ?>
  <div class="alert alert-info">No purchases yet. <a href="<?= APP_URL ?>/products.php">Browse products</a></div>
  <?php else: ?>
  <?php foreach ($orders as $order): ?>
  <?php
  $items = $pdo->prepare("SELECT oi.*, p.digital_file, dt.token, dt.expires_at, dt.download_count, dt.max_downloads, dt.id as token_id
      FROM order_items oi 
      LEFT JOIN products p ON oi.product_id = p.id
      LEFT JOIN download_tokens dt ON dt.order_item_id = oi.id
      WHERE oi.order_id = ?");
  $items->execute([$order['id']]);
  $items = $items->fetchAll();
  ?>
  <div class="card shadow-sm mb-4">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <strong>#<?= e($order['order_number']) ?></strong>
        <span class="text-muted small ms-2"><?= date('M j, Y g:i A', strtotime($order['created_at'])) ?></span>
      </div>
      <div>
        <span class="badge bg-success">Paid</span>
        <a href="<?= APP_URL ?>/invoice.php?order=<?= (int)$order['id'] ?>" class="btn btn-sm btn-outline-primary ms-2" target="_blank">
          <i class="fas fa-file-invoice"></i> Invoice
        </a>
      </div>
    </div>
    <ul class="list-group list-group-flush">
      <?php foreach ($items as $item): ?>
      <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
          <strong><?= e($item['product_title']) ?></strong>
          <div class="small text-muted"><?= formatPrice((float)$item['price']) ?></div>
        </div>
        <?php
        $expired = $item['expires_at'] && strtotime($item['expires_at']) < time();
        $limitReached = $item['max_downloads'] && $item['download_count'] >= $item['max_downloads'];
        ?>
        <?php if ($item['token'] && !$expired && !$limitReached && $item['digital_file']): ?>
        <a href="<?= APP_URL ?>/download.php?token=<?= e($item['token']) ?>" class="btn btn-primary btn-touch btn-sm">
          <i class="fas fa-download me-1"></i> Secure Download
        </a>
        <?php elseif ($expired): ?>
        <span class="badge bg-warning">Download expired</span>
        <?php elseif ($limitReached): ?>
        <span class="badge bg-secondary">Download limit reached</span>
        <?php else: ?>
        <span class="badge bg-secondary">No file</span>
        <?php endif; ?>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php endforeach; ?>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
