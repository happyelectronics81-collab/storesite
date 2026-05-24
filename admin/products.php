<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$adminPage = 'products';
$adminTitle = 'Products';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    if (isset($_POST['delete_id'])) {
        $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([(int)$_POST['delete_id']]);
        flash('success', 'Product deleted.');
    }
    redirect(APP_URL . '/admin/products.php');
}

$products = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC")->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3 mb-0">Products</h1>
  <a href="product-edit.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Product</a>
</div>

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
          <td>
            <img src="<?= productImage($p['thumbnail']) ?>" width="40" height="40" class="rounded me-2" style="object-fit:cover">
            <?= e($p['title']) ?>
          </td>
          <td><?= e($p['category_name'] ?? '-') ?></td>
          <td><?= formatPrice((float)$p['price']) ?></td>
          <td><span class="badge bg-<?= $p['status'] === 'active' ? 'success' : 'secondary' ?>"><?= e($p['status']) ?></span></td>
          <td>
            <a href="product-edit.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
            <form method="post" class="d-inline" onsubmit="return confirm('Delete?')">
              <?= csrfField() ?>
              <input type="hidden" name="delete_id" value="<?= (int)$p['id'] ?>">
              <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
