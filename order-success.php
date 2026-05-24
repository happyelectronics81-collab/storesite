<?php
require_once __DIR__ . '/includes/bootstrap.php';
requireLogin();

$orderId = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ? AND payment_status = ?');
$stmt->execute([$orderId, currentUserId(), 'paid']);
$order = $stmt->fetch();
if (!$order) redirect(APP_URL . '/orders.php');

$pageTitle = pageTitle('Order Confirmed');
$currentPage = 'profile';

require __DIR__ . '/includes/header.php';
?>

<div class="container page-content-mobile py-5 text-center">
  <div class="fade-in-up">
    <i class="fas fa-check-circle fa-5x text-success mb-4"></i>
    <h1 class="h2 fw-bold">Thank You!</h1>
    <p class="lead text-muted">Your order has been confirmed.</p>
    <p>Order <strong>#<?= e($order['order_number']) ?></strong></p>
    <p class="h4 text-primary"><?= formatPrice((float)$order['total']) ?></p>
    <div class="d-grid d-md-flex gap-2 justify-content-center mt-4">
      <a href="<?= APP_URL ?>/orders.php" class="btn btn-primary btn-touch">View Downloads</a>
      <a href="<?= APP_URL ?>/invoice.php?order=<?= (int)$order['id'] ?>" class="btn btn-outline-secondary btn-touch" target="_blank">Download Invoice</a>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
