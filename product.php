<?php
require_once __DIR__ . '/includes/bootstrap.php';

$slug = $_GET['slug'] ?? '';
if (!$slug) redirect(APP_URL . '/products.php');

$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id WHERE p.slug = ? AND p.status = 'active'");
$stmt->execute([$slug]);
$product = $stmt->fetch();
if (!$product) {
    flash('danger', 'Product not found.');
    redirect(APP_URL . '/products.php');
}

$screenshots = $pdo->prepare('SELECT * FROM product_screenshots WHERE product_id = ? ORDER BY sort_order');
$screenshots->execute([$product['id']]);
$screenshots = $screenshots->fetchAll();

$related = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.status = 'active' AND p.id != ? AND (p.category_id = ? OR p.category_id IS NOT NULL)
    ORDER BY p.popularity DESC LIMIT 4");
$related->execute([$product['id'], $product['category_id']]);
$related = $related->fetchAll();

$pageTitle = pageTitle($product['title']);
$currentPage = 'products';

require __DIR__ . '/includes/header.php';
?>

<div class="container page-content-mobile py-4">
  <nav aria-label="breadcrumb" class="d-none d-lg-block mb-3">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= APP_URL ?>/">Home</a></li>
      <li class="breadcrumb-item"><a href="<?= APP_URL ?>/products.php">Products</a></li>
      <li class="breadcrumb-item active"><?= e($product['title']) ?></li>
    </ol>
  </nav>

  <div class="row g-4">
    <div class="col-lg-6">
      <img src="<?= productImage($product['thumbnail']) ?>" class="img-fluid rounded-4 shadow w-100 mb-3" alt="<?= e($product['title']) ?>">
      <?php if ($screenshots): ?>
      <div class="row g-2 product-gallery">
        <?php foreach ($screenshots as $ss): ?>
        <div class="col-4">
          <img src="<?= productImage($ss['image_path']) ?>" class="img-fluid" alt="Screenshot">
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
    <div class="col-lg-6">
      <span class="badge bg-primary mb-2"><?= e($product['category_name'] ?? 'Digital') ?></span>
      <h1 class="h2 fw-bold"><?= e($product['title']) ?></h1>
      <p class="display-6 text-primary fw-bold my-3"><?= formatPrice((float)$product['price']) ?></p>
      <div class="mb-4 text-muted"><?= nl2br(e($product['description'])) ?></div>
      <?php if ($product['demo_url']): ?>
      <a href="<?= e($product['demo_url']) ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary mb-3">
        <i class="fas fa-external-link-alt me-1"></i> Live Demo
      </a>
      <?php endif; ?>
      <div class="d-grid d-lg-block gap-2">
        <a href="<?= APP_URL ?>/checkout.php?buy=<?= (int)$product['id'] ?>" class="btn btn-primary btn-lg btn-touch me-lg-2">
          <i class="fas fa-bolt me-1"></i> Buy Now
        </a>
        <button type="button" class="btn btn-outline-primary btn-lg btn-touch" data-add-cart data-product-id="<?= (int)$product['id'] ?>">
          <i class="fas fa-cart-plus me-1"></i> Add to Cart
        </button>
      </div>
    </div>
  </div>

  <?php if ($related): ?>
  <section class="mt-5 pt-4 border-top">
    <h2 class="h4 fw-bold mb-4">Related Products</h2>
    <div class="row g-4 d-none d-lg-flex">
      <?php foreach ($related as $p): ?>
      <div class="col-md-3"><?php include __DIR__ . '/includes/partials/product-card.php'; ?></div>
      <?php endforeach; ?>
    </div>
    <div class="products-scroll-mobile d-lg-none">
      <?php foreach ($related as $p): ?>
      <?php $mobileCard = true; include __DIR__ . '/includes/partials/product-card.php'; ?>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
