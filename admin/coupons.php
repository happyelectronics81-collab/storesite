<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$adminPage = 'coupons';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    if (isset($_POST['delete_id'])) {
        $pdo->prepare('DELETE FROM coupons WHERE id = ?')->execute([(int)$_POST['delete_id']]);
        flash('success', 'Coupon deleted.');
    } else {
        $code = strtoupper(trim($_POST['code'] ?? ''));
        $type = $_POST['type'] ?? 'percentage';
        $value = (float)($_POST['value'] ?? 0);
        $minOrder = (float)($_POST['min_order'] ?? 0);
        $usageLimit = $_POST['usage_limit'] !== '' ? (int)$_POST['usage_limit'] : null;
        $expires = $_POST['expires_at'] ?: null;
        $pdo->prepare('INSERT INTO coupons (code, type, value, min_order, usage_limit, expires_at) VALUES (?,?,?,?,?,?)')
            ->execute([$code, $type, $value, $minOrder, $usageLimit, $expires]);
        flash('success', 'Coupon created.');
    }
    redirect(APP_URL . '/admin/coupons.php');
}

$coupons = $pdo->query('SELECT * FROM coupons ORDER BY created_at DESC')->fetchAll();
require __DIR__ . '/includes/header.php';
$adminTitle = 'Coupons';
?>

<h1 class="h3 mb-4">Coupons & Discounts</h1>
<div class="row g-4">
  <div class="col-lg-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5>Create Coupon</h5>
        <form method="post">
          <?= csrfField() ?>
          <div class="mb-2"><input type="text" name="code" class="form-control" placeholder="CODE" required></div>
          <div class="mb-2">
            <select name="type" class="form-select">
              <option value="percentage">Percentage</option>
              <option value="flat">Flat Amount</option>
            </select>
          </div>
          <div class="mb-2"><input type="number" step="0.01" name="value" class="form-control" placeholder="Value" required></div>
          <div class="mb-2"><input type="number" step="0.01" name="min_order" class="form-control" placeholder="Min order" value="0"></div>
          <div class="mb-2"><input type="number" name="usage_limit" class="form-control" placeholder="Usage limit (optional)"></div>
          <div class="mb-2"><input type="datetime-local" name="expires_at" class="form-control"></div>
          <button class="btn btn-primary w-100">Create</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <table class="table mb-0">
        <thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Used</th><th>Expires</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($coupons as $c): ?>
          <tr>
            <td><strong><?= e($c['code']) ?></strong></td>
            <td><?= e($c['type']) ?></td>
            <td><?= $c['type'] === 'percentage' ? $c['value'] . '%' : formatPrice((float)$c['value']) ?></td>
            <td><?= (int)$c['used_count'] ?>/<?= $c['usage_limit'] ?? '∞' ?></td>
            <td><?= $c['expires_at'] ? date('M j, Y', strtotime($c['expires_at'])) : 'Never' ?></td>
            <td>
              <form method="post" onsubmit="return confirm('Delete?')">
                <?= csrfField() ?>
                <input type="hidden" name="delete_id" value="<?= (int)$c['id'] ?>">
                <button class="btn btn-sm btn-outline-danger">Delete</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
