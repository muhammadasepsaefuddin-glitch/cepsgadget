<?php
require_once 'config/database.php'; require_once 'includes/functions.php';
$q=trim($_GET['q']??''); $cat=trim($_GET['category']??'');
$sql="SELECT * FROM products WHERE is_active=1"; $params=[];
if($q!==''){$sql.=" AND (name LIKE ? OR description LIKE ?)";$params[]="%$q%";$params[]="%$q%";}
if($cat!==''){$sql.=" AND category=?";$params[]=$cat;}
$sql.=" ORDER BY name";$st=$pdo->prepare($sql);$st->execute($params);$products=$st->fetchAll();
$categories=$pdo->query("SELECT DISTINCT category FROM products WHERE is_active=1 ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
$pageTitle='Katalog Produk';require 'includes/header.php';
?>
<h1 class="section-title mb-4">Katalog Produk</h1>
<form class="row g-2 mb-4"><div class="col-md-6"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Cari nama produk..."></div><div class="col-md-4"><select class="form-select" name="category"><option value="">Semua kategori</option><?php foreach($categories as $c): ?><option <?= $cat===$c?'selected':'' ?> value="<?= e($c) ?>"><?= e($c) ?></option><?php endforeach; ?></select></div><div class="col-md-2"><button class="btn btn-primary w-100">Cari</button></div></form>
<div class="row g-4"><?php foreach($products as $p):$img=product_image($p['image_path']); ?><div class="col-6 col-md-4 col-lg-3"><div class="card product-card"><a href="product.php?id=<?= $p['id'] ?>"><div class="product-image"><?php if($img): ?><img src="<?= e($img) ?>" alt="<?= e($p['name']) ?>"><?php else: ?><i class="bi <?= e($p['icon']) ?> product-placeholder"></i><?php endif; ?></div></a><div class="card-body"><div class="small text-secondary"><?= e($p['category']) ?></div><a class="text-dark text-decoration-none fw-semibold" href="product.php?id=<?= $p['id'] ?>"><?= e($p['name']) ?></a><div class="price mt-2"><?= rupiah($p['price']) ?></div><a href="product.php?id=<?= $p['id'] ?>" class="btn btn-outline-primary btn-sm w-100 mt-3">Detail</a></div></div></div><?php endforeach; ?></div>
<?php if(!$products): ?><div class="alert alert-secondary mt-3">Produk tidak ditemukan.</div><?php endif; ?>
<?php require 'includes/footer.php'; ?>