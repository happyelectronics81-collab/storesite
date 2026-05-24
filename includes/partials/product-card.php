<?php
/** @var array $p */
/** @var bool $mobileCard */
$isMobile = !empty($mobileCard);
$url = APP_URL . '/product.php?slug=' . urlencode($p['slug']);
$cardClass = $isMobile ? 'product-card-mobile' : 'product-card';
?>
<div class="<?= $isMobile ? '' : 'product-card-wrap' ?>">
<article class="<?= $cardClass ?>">
  <a href="<?= $url ?>" class="text-decoration-none product-card-img-wrap d-block">
    <img src="<?= productImage($p['thumbnail'] ?? null) ?>" alt="<?= e($p['title']) ?>">
    <span class="product-price-tag"><?= formatPrice((float)$p['price']) ?></span>
  </a>
  <div class="card-body">
    <span class="category-pill"><?= e($p['category_name'] ?? 'Digital') ?></span>
    <h3 class="card-title h6 mb-0">
      <a href="<?= $url ?>" class="text-decoration-none" style="color:inherit"><?= e($p['title']) ?></a>
    </h3>
    <?php if ($isMobile): ?>
    <div class="product-card-actions d-grid gap-2 mt-3">
      <a href="<?= $url ?>" class="btn btn-ohy-ghost btn-touch">View Details</a>
      <button type="button" class="btn btn-ohy-primary btn-touch" data-add-cart data-product-id="<?= (int)$p['id'] ?>">
        <i class="fas fa-plus me-1"></i> Add to Cart
      </button>
    </div>
    <?php else: ?>
    <div class="product-card-actions d-flex gap-2 mt-3">
      <a href="<?= $url ?>" class="btn btn-ohy-ghost btn-sm flex-grow-1">Details</a>
      <button type="button" class="btn btn-ohy-primary btn-sm px-3" data-add-cart data-product-id="<?= (int)$p['id'] ?>" title="Add to cart">
        <i class="fas fa-plus"></i>
      </button>
    </div>
    <?php endif; ?>
  </div>
</article>
</div>
