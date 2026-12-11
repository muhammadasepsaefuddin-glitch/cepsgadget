<?php
require_once 'config/database.php';require_once 'includes/functions.php';
$id=(int)($_GET['id']??0);$st=$pdo->prepare("SELECT * FROM products WHERE id=? AND is_active=1");$st->execute([$id]);$p=$st->fetch();
if(!$p){http_response_code(404);exit('Produk tidak ditemukan.');}
if($_SERVER['REQUEST_METHOD']==='POST'){$qty=max(1,(int)($_POST['quantity']??1));if($qty>(int)$p['stock']){set_flash('Jumlah melebihi stok tersedia.');}else{$_SESSION['cart'][$id]=($_SESSION['cart'][$id]??0)+$qty;set_flash('Produk ditambahkan ke keranjang.');}header('Location: product.php?id='.$id);exit;}
$img=product_image($p['image_path']);$pageTitle=$p['name'];require 'includes/header.php';
?>
<div class="row g-5"><div class="col-md-6"><?php if($img): ?><img class="detail-image" src="<?= e($img) ?>" alt="<?= e($p['name']) ?>"><?php else: ?><div class="detail-image d-flex align-items-center justify-content-center"><i class="bi <?= e($p['icon']) ?> display-1 text-secondary"></i></div><?php endif; ?></div>
<div class="col-md-6"><div class="text-secondary mb-2"><?= e($p['category']) ?></div><h1 class="fw-bold"><?= e($p['name']) ?></h1><div class="price fs-3 my-3"><?= rupiah($p['price']) ?></div><p><?= nl2br(e($p['description'])) ?></p><p class="small text-secondary">Stok tersedia: <?= (int)$p['stock'] ?></p>
<?php if($p['stock']>0): ?><form method="post" class="d-flex gap-2 mt-4"><input type="number" name="quantity" class="form-control" style="max-width:110px" min="1" max="<?= (int)$p['stock'] ?>" value="1"><button class="btn btn-primary"><i class="bi bi-cart-plus"></i> Tambah ke Keranjang</button></form><?php else: ?><button class="btn btn-secondary" disabled>Stok Habis</button><?php endif; ?></div></div>
<?php require 'includes/footer.php'; ?>