<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'CEPS GADGET';
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | CEPS GADGET</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark main-nav sticky-top">
 <div class="container"><a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-bag-heart-fill me-2"></i>CEPS GADGET</a>
 <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
 <div class="collapse navbar-collapse" id="nav">
  <ul class="navbar-nav me-auto"><li class="nav-item"><a class="nav-link" href="products.php">Semua Produk</a></li>
  <?php if (current_user() && current_user()['role']==='admin'): ?><li class="nav-item"><a class="nav-link" href="admin/index.php">Admin</a></li><?php endif; ?></ul>
  <div class="d-flex align-items-center gap-2">
   <a class="btn btn-outline-light btn-sm" href="cart.php"><i class="bi bi-cart3"></i> Keranjang (<?= cart_count() ?>)</a>
   <?php if (current_user()): ?>
    <a class="btn btn-light btn-sm" href="orders.php">Pesanan</a><span class="text-white small d-none d-lg-inline"><?= e(current_user()['name']) ?></span><a class="btn btn-warning btn-sm" href="logout.php">Keluar</a>
   <?php else: ?><a class="btn btn-light btn-sm" href="login.php">Masuk</a><a class="btn btn-warning btn-sm" href="register.php">Daftar</a><?php endif; ?>
  </div>
 </div></div>
</nav>
<main class="container py-4">
<?php show_flash(); ?>
