<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/checkout-helper.php';

requireLogin();

$orderId = (int)($_GET['order'] ?? $_SESSION['pending_order_id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
$stmt->execute([$orderId, currentUserId()]);
$order = $stmt->fetch();

if (!$order) {
    flash('danger', 'Order not found.');
    redirect(APP_URL . '/orders.php');
}

if ($order['payment_status'] === 'paid') {
    redirect(APP_URL . '/order-success.php?id=' . $orderId);
}

$gateway = $order['payment_gateway'];
$pageTitle = pageTitle('Payment');
$currentPage = 'cart';
$showFooter = false;

// Simulate / process payment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $txnId = strtoupper($gateway) . '_' . bin2hex(random_bytes(8));
    completeOrderPayment($orderId, $txnId);
    unset($_SESSION['pending_order_id']);
    flash('success', 'Payment successful!');
    redirect(APP_URL . '/order-success.php?id=' . $orderId);
}

require __DIR__ . '/includes/header.php';
?>

<div class="container page-content-mobile py-4">
  <div class="row justify-content-center">
    <div class="col-lg-6">
      <div class="card shadow">
        <div class="card-body text-center p-4 p-lg-5">
          <i class="fas fa-credit-card fa-3x text-primary mb-3"></i>
          <h1 class="h4">Complete Payment</h1>
          <p class="text-muted">Order #<?= e($order['order_number']) ?></p>
          <p class="display-6 text-primary fw-bold my-4"><?= formatPrice((float)$order['total']) ?></p>

          <?php if ($gateway === 'razorpay' && setting('razorpay_key_id')): ?>
          <p class="small text-muted">Razorpay integration ready. Add your keys in Admin → Settings.</p>
          <div id="razorpay-button-placeholder" class="mb-3"></div>
          <?php elseif ($gateway === 'stripe' && setting('stripe_public_key')): ?>
          <p class="small text-muted">Stripe integration ready. Configure keys in admin panel.</p>
          <?php elseif ($gateway === 'paypal' && setting('paypal_client_id')): ?>
          <p class="small text-muted">PayPal integration ready. Configure keys in admin panel.</p>
          <?php else: ?>
          <div class="alert alert-info small">
            <strong>Demo mode:</strong> Payment gateway keys not configured. Use the button below to simulate a successful payment for testing.
          </div>
          <?php endif; ?>

          <form method="post">
            <?= csrfField() ?>
            <button type="submit" class="btn btn-primary btn-lg btn-touch w-100">
              <i class="fas fa-check me-2"></i>
              <?= (setting('razorpay_key_id') || setting('stripe_public_key')) ? 'Confirm Payment' : 'Simulate Payment (Demo)' ?>
            </button>
          </form>
          <a href="<?= APP_URL ?>/checkout.php" class="btn btn-link mt-3">Cancel</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if ($gateway === 'razorpay' && setting('razorpay_key_id')): ?>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
// Razorpay checkout can be wired here with key: <?= json_encode(setting('razorpay_key_id')) ?>
</script>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
