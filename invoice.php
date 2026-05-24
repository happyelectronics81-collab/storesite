<?php
require_once __DIR__ . '/includes/bootstrap.php';
requireLogin();

$orderId = (int)($_GET['order'] ?? 0);
$stmt = $pdo->prepare("SELECT o.*, u.name, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ? AND o.user_id = ?");
$stmt->execute([$orderId, currentUserId()]);
$order = $stmt->fetch();
if (!$order) die('Invoice not found');

$items = $pdo->prepare('SELECT * FROM order_items WHERE order_id = ?');
$items->execute([$orderId]);
$items = $items->fetchAll();

$siteName = setting('site_name', 'ohhyess');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Invoice #<?= e($order['order_number']) ?></title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; padding: 20px; }
    table { width: 100%; border-collapse: collapse; margin: 20px 0; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
    th { background: #f5f5f5; }
    .total { font-size: 1.2em; font-weight: bold; }
    @media print { .no-print { display: none; } }
  </style>
</head>
<body>
  <button class="no-print" onclick="window.print()">Print / Save PDF</button>
  <h1><?= e($siteName) ?></h1>
  <p><strong>Invoice</strong> #<?= e($order['order_number']) ?><br>
  Date: <?= date('F j, Y', strtotime($order['created_at'])) ?></p>
  <p><strong>Bill To:</strong><br><?= e($order['name']) ?><br><?= e($order['email']) ?></p>
  <table>
    <thead><tr><th>Product</th><th>Price</th></tr></thead>
    <tbody>
      <?php foreach ($items as $item): ?>
      <tr><td><?= e($item['product_title']) ?></td><td><?= formatPrice((float)$item['price']) ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p>Subtotal: <?= formatPrice((float)$order['subtotal']) ?></p>
  <?php if ($order['discount'] > 0): ?><p>Discount: -<?= formatPrice((float)$order['discount']) ?></p><?php endif; ?>
  <p>Tax: <?= formatPrice((float)$order['tax_amount']) ?></p>
  <p class="total">Total: <?= formatPrice((float)$order['total']) ?></p>
  <p>Payment: <?= e(ucfirst($order['payment_status'])) ?> | TXN: <?= e($order['transaction_id'] ?? 'N/A') ?></p>
</body>
</html>
