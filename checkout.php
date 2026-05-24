<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/checkout-helper.php';

requireLogin();

// Buy now - add single product to cart first
if (!empty($_GET['buy'])) {
    $pid = (int)$_GET['buy'];
    $pdo->prepare('DELETE FROM cart_items WHERE user_id = ?')->execute([currentUserId()]);
    $pdo->prepare('INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, 1)')
        ->execute([currentUserId(), $pid]);
    redirect(APP_URL . '/checkout.php');
}

$pageTitle = pageTitle('Checkout');
$currentPage = 'cart';
$showFooter = false;

$items = getCartItemsForCheckout();
if (empty($items)) {
    flash('warning', 'Your cart is empty.');
    redirect(APP_URL . '/cart.php');
}

$subtotal = 0;
foreach ($items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$discount = 0;
$couponData = null;
$couponCode = $_SESSION['checkout_coupon'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        flash('danger', 'Invalid request.');
        redirect(APP_URL . '/checkout.php');
    }

    if (isset($_POST['apply_coupon'])) {
        $result = applyCoupon($_POST['coupon_code'] ?? '', $subtotal, currentUserId());
        if ($result['valid']) {
            $_SESSION['checkout_coupon'] = strtoupper(trim($_POST['coupon_code']));
            $_SESSION['checkout_coupon_data'] = $result['coupon'];
            flash('success', 'Coupon applied!');
        } else {
            flash('danger', $result['message']);
        }
        redirect(APP_URL . '/checkout.php');
    }

    if (isset($_POST['place_order'])) {
        $coupon = $_SESSION['checkout_coupon_data'] ?? null;
        $discount = $coupon ? ($coupon['type'] === 'percentage'
            ? round($subtotal * $coupon['value'] / 100, 2)
            : min((float)$coupon['value'], $subtotal)) : 0;

        $order = createOrderFromCart(currentUserId(), $coupon, $discount);
        if (!$order) {
            flash('danger', 'Could not create order.');
            redirect(APP_URL . '/checkout.php');
        }

        unset($_SESSION['checkout_coupon'], $_SESSION['checkout_coupon_data']);
        $_SESSION['pending_order_id'] = $order['id'];
        redirect(APP_URL . '/payment.php?order=' . $order['id']);
    }
}

if (!empty($_SESSION['checkout_coupon_data'])) {
    $couponData = $_SESSION['checkout_coupon_data'];
    $result = applyCoupon($couponData['code'], $subtotal, currentUserId());
    if ($result['valid']) $discount = $result['discount'];
}

$tax = calculateTax($subtotal - $discount);
$total = max(0, $subtotal - $discount + $tax);
$gateway = setting('payment_gateway', 'razorpay');

require __DIR__ . '/includes/header.php';
?>

<div class="container page-content-mobile py-4">
  <h1 class="h3 fw-bold mb-4">Checkout</h1>
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card shadow-sm mb-4">
        <div class="card-header"><strong>Order Items</strong></div>
        <ul class="list-group list-group-flush">
          <?php foreach ($items as $item): ?>
          <li class="list-group-item d-flex justify-content-between">
            <span><?= e($item['title']) ?> × <?= (int)$item['quantity'] ?></span>
            <strong><?= formatPrice($item['price'] * $item['quantity']) ?></strong>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Apply Coupon</h5>
          <form method="post" class="row g-2">
            <?= csrfField() ?>
            <div class="col-8">
              <input type="text" name="coupon_code" class="form-control" placeholder="Discount code" value="<?= e($couponCode) ?>">
            </div>
            <div class="col-4">
              <button type="submit" name="apply_coupon" value="1" class="btn btn-outline-primary w-100">Apply</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5>Order Summary</h5>
          <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><span><?= formatPrice($subtotal) ?></span></div>
          <?php if ($discount > 0): ?>
          <div class="d-flex justify-content-between mb-2 text-success"><span>Discount</span><span>-<?= formatPrice($discount) ?></span></div>
          <?php endif; ?>
          <div class="d-flex justify-content-between mb-2"><span>Tax (GST/VAT)</span><span><?= formatPrice($tax) ?></span></div>
          <hr>
          <div class="d-flex justify-content-between mb-3">
            <strong>Total</strong>
            <strong class="text-primary h5"><?= formatPrice($total) ?></strong>
          </div>
          <p class="small text-muted mb-3">
            <i class="fas fa-lock me-1"></i> Payment via <?= e(ucfirst($gateway)) ?>
          </p>
          <form method="post">
            <?= csrfField() ?>
            <button type="submit" name="place_order" value="1" class="btn btn-primary btn-touch w-100">
              Pay <?= formatPrice($total) ?>
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
