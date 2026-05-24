<?php
requireAdmin();
$admin = currentAdmin();
$adminPage = $adminPage ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en" data-mdb-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($adminTitle ?? 'Admin') ?> | ohhyess Admin</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/mdb-ui-kit@7.3.2/css/mdb.min.css" rel="stylesheet">
  <link href="<?= APP_URL ?>/assets/css/custom.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?= APP_URL ?>/admin/index.php"><i class="fas fa-bolt"></i> Admin</a>
    <button class="navbar-toggler" data-mdb-collapse-init data-mdb-target="#adminNav"><i class="fas fa-bars text-white"></i></button>
    <div class="collapse navbar-collapse" id="adminNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link <?= $adminPage === 'dashboard' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/index.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link <?= $adminPage === 'products' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/products.php">Products</a></li>
        <li class="nav-item"><a class="nav-link <?= $adminPage === 'orders' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/orders.php">Orders</a></li>
        <li class="nav-item"><a class="nav-link <?= $adminPage === 'users' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/users.php">Users</a></li>
        <li class="nav-item"><a class="nav-link <?= $adminPage === 'coupons' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/coupons.php">Coupons</a></li>
        <li class="nav-item"><a class="nav-link <?= $adminPage === 'reports' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/reports.php">Reports</a></li>
        <li class="nav-item"><a class="nav-link <?= $adminPage === 'support' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/support.php">Support</a></li>
        <?php if (isSuperAdmin()): ?>
        <li class="nav-item"><a class="nav-link <?= $adminPage === 'settings' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/settings.php">Settings</a></li>
        <?php endif; ?>
      </ul>
      <span class="navbar-text text-white me-3"><?= e($admin['name']) ?> (<?= e($admin['role']) ?>)</span>
      <a href="<?= APP_URL ?>/" class="btn btn-outline-light btn-sm me-2">View Site</a>
      <button class="btn btn-link text-white p-2" data-theme-toggle><i class="fas fa-sun theme-icon-dark"></i><i class="fas fa-moon theme-icon-light d-none"></i></button>
      <a href="<?= APP_URL ?>/admin/logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>
<div class="container-fluid py-4">
<?php $flash = getFlash(); if ($flash): ?>
<div class="alert alert-<?= e($flash['type']) ?> alert-dismissible"><?= e($flash['message']) ?><button type="button" class="btn-close" data-mdb-dismiss="alert"></button></div>
<?php endif; ?>
