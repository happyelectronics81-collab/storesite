<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = pageTitle('Products');
$currentPage = 'products';

$search = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$sort = $_GET['sort'] ?? 'popular';
$minPrice = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? (float)$_GET['min_price'] : null;
$maxPrice = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (float)$_GET['max_price'] : null;

$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();

$where = ["p.status = 'active'"];
$params = [];

if ($search) {
    $where[] = '(p.title LIKE ? OR p.description LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($category) {
    $where[] = 'c.slug = ?';
    $params[] = $category;
}
if ($minPrice !== null) {
    $where[] = 'p.price >= ?';
    $params[] = $minPrice;
}
if ($maxPrice !== null) {
    $where[] = 'p.price <= ?';
    $params[] = $maxPrice;
}

$orderBy = match ($sort) {
    'price_low' => 'p.price ASC',
    'price_high' => 'p.price DESC',
    'newest' => 'p.created_at DESC',
    default => 'p.popularity DESC, p.created_at DESC',
};

$sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
    FROM products p LEFT JOIN categories c ON p.category_id = c.id 
    WHERE " . implode(' AND ', $where) . " ORDER BY $orderBy";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<div class="container page-content-mobile py-4 py-lg-5">
  <div class="mb-4 reveal">
    <p class="section-label">Browse catalog</p>
    <h1 class="section-title">All Products</h1>
  </div>

  <div class="filter-card reveal">
      <form method="get" class="row g-3 align-items-end">
        <div class="col-12 col-lg-4">
          <label class="form-label">Search</label>
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-search"></i></span>
            <input type="text" name="q" class="form-control" placeholder="Search products..." value="<?= e($search) ?>">
          </div>
        </div>
        <div class="col-6 col-lg-2">
          <label class="form-label">Category</label>
          <select name="category" class="form-select">
            <option value="">All</option>
            <?php foreach ($categories as $cat): ?>
            <option value="<?= e($cat['slug']) ?>" <?= $category === $cat['slug'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-6 col-lg-2">
          <label class="form-label">Sort</label>
          <select name="sort" class="form-select">
            <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>Popularity</option>
            <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Price: Low</option>
            <option value="price_high" <?= $sort === 'price_high' ? 'selected' : '' ?>>Price: High</option>
            <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
          </select>
        </div>
        <div class="col-6 col-lg-1">
          <label class="form-label">Min</label>
          <input type="number" name="min_price" class="form-control" step="0.01" value="<?= e($_GET['min_price'] ?? '') ?>" placeholder="0">
        </div>
        <div class="col-6 col-lg-1">
          <label class="form-label">Max</label>
          <input type="number" name="max_price" class="form-control" step="0.01" value="<?= e($_GET['max_price'] ?? '') ?>" placeholder="999">
        </div>
        <div class="col-12 col-lg-2">
          <button type="submit" class="btn btn-ohy-primary btn-touch w-100">Apply Filters</button>
        </div>
      </form>
  </div>

  <?php if (empty($products)): ?>
  <div class="glass-card p-4 text-center text-muted">No products found. Try different filters.</div>
  <?php else: ?>
  <p class="text-muted mb-3"><?= count($products) ?> product(s)</p>
  <div class="row g-4 d-none d-lg-flex">
    <?php foreach ($products as $p): ?>
    <div class="col-md-6 col-lg-4 col-xl-3">
      <?php include __DIR__ . '/includes/partials/product-card.php'; ?>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="products-scroll-mobile d-lg-none">
    <?php foreach ($products as $p): ?>
    <?php $mobileCard = true; include __DIR__ . '/includes/partials/product-card.php'; ?>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
