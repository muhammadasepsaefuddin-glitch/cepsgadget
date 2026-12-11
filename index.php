<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
$products=$pdo->query("SELECT * FROM products WHERE is_active=1 ORDER BY created_at DESC LIMIT 8")->fetchAll();
$pageTitle='Beranda'; require 'includes/header.php';
?>
<section class="hero mb-5"><div class="row align-items-center"><div class="col-lg-8">
<span class="badge text-bg-warning mb-3">CEPS GADGET STORE</span><h1>Temukan gadget yang mendukung aktivitasmu.</h1>
<p class="lead">Pilihan smartphone, laptop, audio, dan aksesoris dengan pengalaman belanja yang praktis dan nyaman.</p>
<a href="products.php" class="btn btn-warning btn-lg fw-semibold">Belanja Sekarang <i class="bi bi-arrow-right"></i></a>
</div><div class="col-lg-4 text-center d-none d-lg-block"><i class="bi bi-phone display-1"></i><i class="bi bi-headphones display-2 ms-3"></i></div></div></section>
<div class="d-flex justify-content-between align-items-center mb-3"><h2 class="section-title">Produk Terbaru</h2><a href="products.php">Lihat semua</a></div>
<div class="row g-4"><?php foreach($products as $p): $img=product_image($p['image_path']); ?>
<div class="col-6 col-md-4 col-lg-3"><div class="card product-card">
<a href="product.php?id=<?= (int)$p['id'] ?>" class="text-decoration-none text-dark"><div class="product-image"><?php if($img): ?><img src="<?= e($img) ?>" alt="<?= e($p['name']) ?>"><?php else: ?><i class="bi <?= e($p['icon']) ?> product-placeholder"></i><?php endif; ?></div></a>
<div class="card-body"><div class="small text-secondary"><?= e($p['category']) ?></div><a class="text-decoration-none text-dark fw-semibold" href="product.php?id=<?= (int)$p['id'] ?>"><?= e($p['name']) ?></a><div class="price mt-2"><?= rupiah($p['price']) ?></div><a class="btn btn-outline-primary btn-sm w-100 mt-3" href="product.php?id=<?= (int)$p['id'] ?>">Lihat Produk</a></div></div></div>
<?php endforeach; ?></div>
<?php require 'includes/footer.php'; ?>