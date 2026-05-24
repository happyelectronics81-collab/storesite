<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$adminPage = 'products';
$id = (int)($_GET['id'] ?? 0);
$product = null;
$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $product = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $title = trim($_POST['title'] ?? '');
    $slug = slugify($_POST['slug'] ?? $title);
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $categoryId = (int)($_POST['category_id'] ?? 0) ?: null;
    $status = $_POST['status'] ?? 'active';
    $demoUrl = trim($_POST['demo_url'] ?? '');

    $thumbnail = $product['thumbnail'] ?? null;
    if (!empty($_FILES['thumbnail']['name'])) {
        $thumbnail = uploadFile($_FILES['thumbnail'], 'products', ['jpg','jpeg','png','gif','webp']) ?: $thumbnail;
    }

    $digitalFile = $product['digital_file'] ?? null;
    if (!empty($_FILES['digital_file']['name'])) {
        $digitalFile = uploadFile($_FILES['digital_file'], 'digital', ['zip','pdf','rar','7z','mp4','mp3']) ?: $digitalFile;
    }

    if ($id && $product) {
        $pdo->prepare("UPDATE products SET category_id=?, title=?, slug=?, description=?, price=?, demo_url=?, thumbnail=?, digital_file=?, status=? WHERE id=?")
            ->execute([$categoryId, $title, $slug, $description, $price, $demoUrl, $thumbnail, $digitalFile, $status, $id]);
        flash('success', 'Product updated.');
    } else {
        $pdo->prepare("INSERT INTO products (category_id, title, slug, description, price, demo_url, thumbnail, digital_file, status) VALUES (?,?,?,?,?,?,?,?,?)")
            ->execute([$categoryId, $title, $slug, $description, $price, $demoUrl, $thumbnail, $digitalFile, $status]);
        $id = (int)$pdo->lastInsertId();
        flash('success', 'Product created.');
    }

    if (!empty($_FILES['screenshots']['name'][0])) {
        foreach ($_FILES['screenshots']['name'] as $i => $name) {
            if ($_FILES['screenshots']['error'][$i] === UPLOAD_ERR_OK) {
                $file = [
                    'name' => $name,
                    'type' => $_FILES['screenshots']['type'][$i],
                    'tmp_name' => $_FILES['screenshots']['tmp_name'][$i],
                    'error' => $_FILES['screenshots']['error'][$i],
                    'size' => $_FILES['screenshots']['size'][$i],
                ];
                $path = uploadFile($file, 'products');
                if ($path) {
                    $pdo->prepare('INSERT INTO product_screenshots (product_id, image_path) VALUES (?, ?)')->execute([$id, $path]);
                }
            }
        }
    }
    redirect(APP_URL . '/admin/product-edit.php?id=' . $id);
}

$screenshots = [];
if ($id) {
    $ss = $pdo->prepare('SELECT * FROM product_screenshots WHERE product_id = ?');
    $ss->execute([$id]);
    $screenshots = $ss->fetchAll();
}

$adminTitle = $id ? 'Edit Product' : 'Add Product';
require __DIR__ . '/includes/header.php';
?>

<h1 class="h3 mb-4"><?= $id ? 'Edit' : 'Add' ?> Product</h1>
<form method="post" enctype="multipart/form-data" class="card shadow-sm">
  <div class="card-body">
    <?= csrfField() ?>
    <div class="row g-3">
      <div class="col-md-8">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" required value="<?= e($product['title'] ?? '') ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Slug</label>
        <input type="text" name="slug" class="form-control" value="<?= e($product['slug'] ?? '') ?>">
      </div>
      <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="5"><?= e($product['description'] ?? '') ?></textarea>
      </div>
      <div class="col-md-4">
        <label class="form-label">Price</label>
        <input type="number" step="0.01" name="price" class="form-control" required value="<?= e($product['price'] ?? '0') ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-select">
          <option value="">None</option>
          <?php foreach ($categories as $c): ?>
          <option value="<?= $c['id'] ?>" <?= ($product['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
          <option value="active" <?= ($product['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
          <option value="inactive" <?= ($product['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Demo URL</label>
        <input type="url" name="demo_url" class="form-control" value="<?= e($product['demo_url'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Thumbnail</label>
        <input type="file" name="thumbnail" class="form-control" accept="image/*">
      </div>
      <div class="col-md-6">
        <label class="form-label">Digital File (ZIP, PDF, etc.)</label>
        <input type="file" name="digital_file" class="form-control">
        <?php if (!empty($product['digital_file'])): ?><small class="text-muted">Current: <?= e(basename($product['digital_file'])) ?></small><?php endif; ?>
      </div>
      <div class="col-md-6">
        <label class="form-label">Screenshots</label>
        <input type="file" name="screenshots[]" class="form-control" accept="image/*" multiple>
      </div>
    </div>
    <?php if ($screenshots): ?>
    <div class="mt-3 d-flex gap-2 flex-wrap">
      <?php foreach ($screenshots as $ss): ?>
      <img src="<?= productImage($ss['image_path']) ?>" height="60" class="rounded">
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <button type="submit" class="btn btn-primary mt-4">Save Product</button>
    <a href="products.php" class="btn btn-link">Cancel</a>
  </div>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
