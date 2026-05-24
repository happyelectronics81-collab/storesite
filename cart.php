<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = pageTitle('Cart');
$currentPage = 'cart';
$showFooter = false;

$userId = currentUserId();
$sessionId = cartSessionId();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $action = $_POST['action'] ?? '';
    $itemId = (int)($_POST['item_id'] ?? 0);
    if ($action === 'remove' && $itemId) {
        if ($userId) {
            $pdo->prepare('DELETE FROM cart_items WHERE id = ? AND user_id = ?')->execute([$itemId, $userId]);
        } else {
            $pdo->prepare('DELETE FROM cart_items WHERE id = ? AND session_id = ? AND user_id IS NULL')->execute([$itemId, $sessionId]);
        }
        flash('success', 'Item removed from cart.');
    } elseif ($action === 'update' && $itemId) {
        $qty = max(1, (int)($_POST['quantity'] ?? 1));
        if ($userId) {
            $pdo->prepare('UPDATE cart_items SET quantity = ? WHERE id = ? AND user_id = ?')->execute([$qty, $itemId, $userId]);
        } else {
            $pdo->prepare('UPDATE cart_items SET quantity = ? WHERE id = ? AND session_id = ? AND user_id IS NULL')->execute([$qty, $itemId, $sessionId]);
        }
    }
    redirect(APP_URL . '/cart.php');
}

if ($userId) {
    $stmt = $pdo->prepare("SELECT ci.*, p.title, p.slug, p.price, p.thumbnail FROM cart_items ci 
        JOIN products p ON ci.product_id = p.id WHERE ci.user_id = ?");
    $stmt->execute([$userId]);
} else {
    $stmt = $pdo->prepare("SELECT ci.*, p.title, p.slug, p.price, p.thumbnail FROM cart_items ci 
        JOIN products p ON ci.product_id = p.id WHERE ci.session_id = ? AND ci.user_id IS NULL");
    $stmt->execute([$sessionId]);
}
$items = $stmt->fetchAll();
$subtotal = 0;
foreach ($items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

require __DIR__ . '/includes/header.php';
?>

<div class="container page-content-mobile py-4">
  <h1 class="h3 fw-bold mb-4">Shopping Cart</h1>

  <?php if (empty($items)): ?>
  <div class="text-center py-5">
    <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
    <p class="text-muted">Your cart is empty</p>
    <a href="<?= APP_URL ?>/products.php" class="btn btn-primary btn-touch">Browse Products</a>
  </div>
  <?php else: ?>
  <div class="row g-4">
    <div class="col-lg-8">
      <?php foreach ($items as $item): ?>
      <div class="card shadow-sm mb-3">
        <div class="card-body">
          <div class="row align-items-center g-3">
            <div class="col-4 col-md-3">
              <img src="<?= productImage($item['thumbnail']) ?>" class="img-fluid rounded" alt="">
            </div>
            <div class="col-8 col-md-5">
              <h5 class="h6 mb-1"><a href="<?= APP_URL ?>/product.php?slug=<?= urlencode($item['slug']) ?>" class="text-decoration-none"><?= e($item['title']) ?></a></h5>
              <p class="text-primary fw-bold mb-0"><?= formatPrice((float)$item['price']) ?></p>
            </div>
            <div class="col-6 col-md-2">
              <form method="post" class="d-flex align-items-center gap-1">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="item_id" value="<?= (int)$item['id'] ?>">
                <input type="number" name="quantity" value="<?= (int)$item['quantity'] ?>" min="1" class="form-control form-control-sm" style="width:60px" onchange="this.form.submit()">
              </form>
            </div>
            <div class="col-6 col-md-2 text-end">
              <form method="post">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="remove">
                <input type="hidden" name="item_id" value="<?= (int)$item['id'] ?>">
                <button type="submit" class="btn btn-link text-danger p-0"><i class="fas fa-trash"></i></button>
              </form>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="col-lg-4">
      <div class="card shadow-sm sticky-top" style="top: 80px">
        <div class="card-body">
          <h5 class="card-title">Order Summary</h5>
          <div class="d-flex justify-content-between mb-2">
            <span>Subtotal</span>
            <strong><?= formatPrice($subtotal) ?></strong>
          </div>
          <hr>
          <div class="d-flex justify-content-between mb-3">
            <span class="fw-bold">Total</span>
            <strong class="text-primary h5 mb-0"><?= formatPrice($subtotal) ?></strong>
          </div>
          <?php if (currentUser()): ?>
          <a href="<?= APP_URL ?>/checkout.php" class="btn btn-primary btn-touch w-100">Proceed to Checkout</a>
          <?php else: ?>
          <a href="<?= APP_URL ?>/login.php?redirect=<?= urlencode(APP_URL . '/checkout.php') ?>" class="btn btn-primary btn-touch w-100">Login to Checkout</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
