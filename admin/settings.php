<?php
require_once __DIR__ . '/../includes/bootstrap.php';
requireSuperAdmin();
$adminPage = 'settings';

$keys = [
    'site_name', 'site_tagline', 'footer_text', 'currency', 'currency_symbol',
    'tax_gst_percent', 'tax_vat_percent', 'payment_gateway',
    'razorpay_key_id', 'razorpay_key_secret', 'stripe_public_key', 'stripe_secret_key',
    'paypal_client_id', 'paypal_secret', 'download_expiry_hours', 'email_from',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    foreach ($keys as $key) {
        if (isset($_POST[$key])) {
            $val = trim($_POST[$key]);
            $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?')
                ->execute([$key, $val, $val]);
        }
    }
    flash('success', 'Settings saved.');
    redirect(APP_URL . '/admin/settings.php');
}

$settings = [];
$stmt = $pdo->query('SELECT setting_key, setting_value FROM settings');
while ($row = $stmt->fetch()) $settings[$row['setting_key']] = $row['setting_value'];

require __DIR__ . '/includes/header.php';
$adminTitle = 'Settings';
?>

<h1 class="h3 mb-4">Website Settings</h1>
<form method="post" class="card shadow-sm">
  <div class="card-body">
    <?= csrfField() ?>
    <h5 class="mb-3">Branding</h5>
    <div class="row g-3 mb-4">
      <div class="col-md-6"><label class="form-label">Site Name</label><input type="text" name="site_name" class="form-control" value="<?= e($settings['site_name'] ?? '') ?>"></div>
      <div class="col-md-6"><label class="form-label">Tagline</label><input type="text" name="site_tagline" class="form-control" value="<?= e($settings['site_tagline'] ?? '') ?>"></div>
      <div class="col-12"><label class="form-label">Footer Text</label><input type="text" name="footer_text" class="form-control" value="<?= e($settings['footer_text'] ?? '') ?>"></div>
    </div>

    <h5 class="mb-3">Currency & Tax</h5>
    <div class="row g-3 mb-4">
      <div class="col-md-3"><label class="form-label">Currency</label><input type="text" name="currency" class="form-control" value="<?= e($settings['currency'] ?? 'INR') ?>"></div>
      <div class="col-md-3"><label class="form-label">Symbol</label><input type="text" name="currency_symbol" class="form-control" value="<?= e($settings['currency_symbol'] ?? '₹') ?>"></div>
      <div class="col-md-3"><label class="form-label">GST %</label><input type="number" step="0.01" name="tax_gst_percent" class="form-control" value="<?= e($settings['tax_gst_percent'] ?? '18') ?>"></div>
      <div class="col-md-3"><label class="form-label">VAT %</label><input type="number" step="0.01" name="tax_vat_percent" class="form-control" value="<?= e($settings['tax_vat_percent'] ?? '0') ?>"></div>
    </div>

    <h5 class="mb-3">Payment Gateway</h5>
    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <label class="form-label">Active Gateway</label>
        <select name="payment_gateway" class="form-select">
          <?php foreach (['razorpay','stripe','paypal'] as $g): ?>
          <option value="<?= $g ?>" <?= ($settings['payment_gateway'] ?? '') === $g ? 'selected' : '' ?>><?= ucfirst($g) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4"><label class="form-label">Razorpay Key ID</label><input type="text" name="razorpay_key_id" class="form-control" value="<?= e($settings['razorpay_key_id'] ?? '') ?>"></div>
      <div class="col-md-4"><label class="form-label">Razorpay Secret</label><input type="password" name="razorpay_key_secret" class="form-control" value="<?= e($settings['razorpay_key_secret'] ?? '') ?>"></div>
      <div class="col-md-4"><label class="form-label">Stripe Public Key</label><input type="text" name="stripe_public_key" class="form-control" value="<?= e($settings['stripe_public_key'] ?? '') ?>"></div>
      <div class="col-md-4"><label class="form-label">Stripe Secret</label><input type="password" name="stripe_secret_key" class="form-control" value="<?= e($settings['stripe_secret_key'] ?? '') ?>"></div>
      <div class="col-md-4"><label class="form-label">PayPal Client ID</label><input type="text" name="paypal_client_id" class="form-control" value="<?= e($settings['paypal_client_id'] ?? '') ?>"></div>
      <div class="col-md-4"><label class="form-label">PayPal Secret</label><input type="password" name="paypal_secret" class="form-control" value="<?= e($settings['paypal_secret'] ?? '') ?>"></div>
    </div>

    <h5 class="mb-3">Downloads & Email</h5>
    <div class="row g-3">
      <div class="col-md-4"><label class="form-label">Download Expiry (hours, 0=never)</label><input type="number" name="download_expiry_hours" class="form-control" value="<?= e($settings['download_expiry_hours'] ?? '72') ?>"></div>
      <div class="col-md-4"><label class="form-label">From Email</label><input type="email" name="email_from" class="form-control" value="<?= e($settings['email_from'] ?? '') ?>"></div>
    </div>

    <button type="submit" class="btn btn-primary mt-4">Save Settings</button>
  </div>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
