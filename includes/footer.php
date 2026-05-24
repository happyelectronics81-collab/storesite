<?php
$currentPage = $currentPage ?? '';
$footerText = setting('footer_text', '© 2026 ohhyess. All rights reserved.');
?>

<?php if (($showFooter ?? true) && !in_array($currentPage, ['cart', 'checkout'])): ?>
<footer class="site-footer d-none d-lg-block">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-5">
        <div class="footer-brand text-gradient mb-3"><i class="fas fa-bolt me-2"></i><?= e(setting('site_name', 'ohhyess')) ?></div>
        <p class="text-muted mb-4" style="max-width:320px"><?= e(setting('site_tagline', 'Premium Digital Products')) ?>. Instant downloads, secure checkout, premium quality.</p>
        <div class="d-flex gap-3">
          <a href="#" class="text-muted"><i class="fab fa-twitter fa-lg"></i></a>
          <a href="#" class="text-muted"><i class="fab fa-instagram fa-lg"></i></a>
          <a href="#" class="text-muted"><i class="fab fa-github fa-lg"></i></a>
        </div>
      </div>
      <div class="col-6 col-md-2">
        <h6>Shop</h6>
        <ul class="list-unstyled d-flex flex-column gap-2">
          <li><a href="<?= APP_URL ?>/products.php">Products</a></li>
          <li><a href="<?= APP_URL ?>/cart.php">Cart</a></li>
        </ul>
      </div>
      <div class="col-6 col-md-2">
        <h6>Support</h6>
        <ul class="list-unstyled d-flex flex-column gap-2">
          <li><a href="<?= APP_URL ?>/faq.php">FAQ</a></li>
          <li><a href="<?= APP_URL ?>/contact.php">Contact</a></li>
        </ul>
      </div>
      <div class="col-md-3">
        <h6>Account</h6>
        <ul class="list-unstyled d-flex flex-column gap-2">
          <?php if (currentUser()): ?>
          <li><a href="<?= APP_URL ?>/profile.php">Profile</a></li>
          <li><a href="<?= APP_URL ?>/orders.php">My Downloads</a></li>
          <?php else: ?>
          <li><a href="<?= APP_URL ?>/login.php">Login</a></li>
          <li><a href="<?= APP_URL ?>/register.php">Create Account</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
    <hr class="my-4 opacity-25">
    <p class="text-center text-muted mb-0 small"><?= e($footerText) ?></p>
  </div>
</footer>
<?php endif; ?>

<nav class="mobile-bottom-nav d-lg-none" aria-label="Main navigation">
  <a href="<?= APP_URL ?>/index.php" class="<?= $currentPage === 'home' ? 'active' : '' ?>">
    <i class="fas fa-home"></i><span>Home</span>
  </a>
  <a href="<?= APP_URL ?>/products.php" class="<?= $currentPage === 'products' ? 'active' : '' ?>">
    <i class="fas fa-store"></i><span>Shop</span>
  </a>
  <a href="<?= APP_URL ?>/cart.php" class="<?= $currentPage === 'cart' ? 'active' : '' ?>">
    <i class="fas fa-bag-shopping"></i><span>Cart</span>
  </a>
  <a href="<?= APP_URL ?>/<?= currentUser() ? 'profile.php' : 'login.php' ?>" class="<?= $currentPage === 'profile' ? 'active' : '' ?>">
    <i class="fas fa-circle-user"></i><span>Profile</span>
  </a>
</nav>

<script src="https://cdn.jsdelivr.net/npm/mdb-ui-kit@7.3.2/js/mdb.umd.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
</body>
</html>
