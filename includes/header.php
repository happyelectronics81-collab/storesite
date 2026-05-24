<?php
/** @var string $pageTitle */
/** @var string $currentPage */
$currentPage = $currentPage ?? '';
$siteName = setting('site_name', 'ohhyess');
$cartCount = getCartCount();
$user = currentUser();
$bodyClass = $bodyClass ?? '';
?>
<!DOCTYPE html>
<html lang="en" data-mdb-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#08080c">
  <title><?= $pageTitle ?? pageTitle('Home') ?></title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/mdb-ui-kit@7.3.2/css/mdb.min.css" rel="stylesheet">
  <link href="<?= APP_URL ?>/assets/css/custom.css" rel="stylesheet">
  <script>window.APP_URL = <?= json_encode(APP_URL) ?>;</script>
</head>
<body class="has-mobile-nav <?= e($bodyClass) ?>">

<!-- Desktop Navbar -->
<nav class="navbar navbar-expand-lg sticky-top desktop-navbar" id="mainNav">
  <div class="container">
    <a class="navbar-brand-ohy text-decoration-none" href="<?= APP_URL ?>/index.php">
      <span class="brand-icon"><i class="fas fa-bolt"></i></span>
      <span class="text-gradient"><?= e($siteName) ?></span>
    </a>
    <button class="navbar-toggler border-0" type="button" data-mdb-collapse-init data-mdb-target="#navbarNav">
      <i class="fas fa-bars"></i>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto nav-pills-ohy gap-1">
        <li class="nav-item"><a class="nav-link <?= $currentPage === 'home' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage === 'products' ? 'active' : '' ?>" href="<?= APP_URL ?>/products.php">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/faq.php">FAQ</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= APP_URL ?>/contact.php">Contact</a></li>
      </ul>
      <ul class="navbar-nav align-items-center gap-2">
        <li class="nav-item">
          <button class="theme-toggle-btn" data-theme-toggle type="button" aria-label="Toggle theme">
            <i class="fas fa-sun theme-icon-dark"></i>
            <i class="fas fa-moon theme-icon-light d-none"></i>
          </button>
        </li>
        <li class="nav-item">
          <a class="cart-nav-btn" href="<?= APP_URL ?>/cart.php" aria-label="Cart">
            <i class="fas fa-shopping-bag"></i>
            <span class="badge rounded-pill cart-badge cart-count-badge <?= $cartCount < 1 ? 'd-none' : '' ?>"><?= $cartCount ?></span>
          </a>
        </li>
        <?php if ($user): ?>
        <li class="nav-item dropdown">
          <a class="btn btn-ohy-ghost btn-sm dropdown-toggle" href="#" data-mdb-dropdown-init>
            <?= e(explode(' ', $user['name'])[0]) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius:16px">
            <li><a class="dropdown-item" href="<?= APP_URL ?>/profile.php"><i class="fas fa-user me-2 opacity-50"></i>Profile</a></li>
            <li><a class="dropdown-item" href="<?= APP_URL ?>/orders.php"><i class="fas fa-download me-2 opacity-50"></i>Downloads</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="<?= APP_URL ?>/logout.php">Logout</a></li>
          </ul>
        </li>
        <?php else: ?>
        <li class="nav-item"><a class="btn btn-ohy-ghost btn-sm" href="<?= APP_URL ?>/login.php">Login</a></li>
        <li class="nav-item"><a class="btn btn-ohy-primary btn-sm px-4" href="<?= APP_URL ?>/register.php">Get Started</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Mobile AppBar -->
<header class="mobile-appbar navbar px-3 d-lg-none">
  <a class="navbar-brand-ohy text-decoration-none mb-0" href="<?= APP_URL ?>/index.php">
    <span class="brand-icon" style="width:32px;height:32px;font-size:0.75rem"><i class="fas fa-bolt"></i></span>
    <span class="text-gradient" style="font-size:1.1rem"><?= e($siteName) ?></span>
  </a>
  <div class="d-flex align-items-center gap-2">
    <button class="theme-toggle-btn" data-theme-toggle type="button" style="width:38px;height:38px">
      <i class="fas fa-sun theme-icon-dark small"></i>
      <i class="fas fa-moon theme-icon-light d-none small"></i>
    </button>
    <?php if ($currentPage !== 'cart'): ?>
    <a href="<?= APP_URL ?>/cart.php" class="cart-nav-btn" style="width:38px;height:38px">
      <i class="fas fa-shopping-bag small"></i>
      <span class="badge rounded-pill cart-badge cart-count-badge <?= $cartCount < 1 ? 'd-none' : '' ?>"><?= $cartCount ?></span>
    </a>
    <?php endif; ?>
  </div>
</header>

<div id="cartToast" class="ohy-toast"><i class="fas fa-check-circle me-2"></i>Added to cart</div>

<?php $flash = getFlash(); if ($flash): ?>
<div class="container flash-container mt-3">
  <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show shadow-sm" role="alert">
    <?= e($flash['message']) ?>
    <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
  </div>
</div>
<?php endif; ?>
