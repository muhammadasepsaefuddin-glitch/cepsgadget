<?php
require_once 'config/database.php';require_once 'includes/functions.php';
if(isset($_GET['remove'])){unset($_SESSION['cart'][(int)$_GET['remove']]);header('Location: cart.php');exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){foreach(($_POST['qty']??[]) as $id=>$qty){$id=(int)$id;$qty=max(0,(int)$qty);if($qty===0)unset($_SESSION['cart'][$id]);else $_SESSION['cart'][$id]=$qty;}header('Location: cart.php');exit;}
$cart=$_SESSION['cart']??[];$items=[];$total=0;
if($cart){$ids=array_keys($cart);$marks=implode(',',array_fill(0,count($ids),'?'));$st=$pdo->prepare("SELECT * FROM products WHERE id IN ($marks)");$st->execute($ids);foreach($st as $p){$p['qty']=$cart[$p['id']];$p['subtotal']=$p['qty']*$p['price'];$total+=$p['subtotal'];$items[]=$p;}}
$pageTitle='Keranjang';require 'includes/header.php';
?>
<h1 class="section-title mb-4">Keranjang Belanja</h1><?php if(!$items): ?><div class="content-card p-5 text-center"><i class="bi bi-cart-x display-3 text-secondary"></i><h4 class="mt-3">Keranjang masih kosong</h4><a href="products.php" class="btn btn-primary mt-2">Mulai Belanja</a></div><?php else: ?>
<form method="post"><div class="table-responsive content-card p-3"><table class="table align-middle"><thead><tr><th>Produk</th><th>Harga</th><th width="130">Jumlah</th><th>Subtotal</th><th></th></tr></thead><tbody><?php foreach($items as $p): ?><tr><td><?= e($p['name']) ?></td><td><?= rupiah($p['price']) ?></td><td><input class="form-control" type="number" min="0" max="<?= (int)$p['stock'] ?>" name="qty[<?= $p['id'] ?>]" value="<?= $p['qty'] ?>"></td><td><?= rupiah($p['subtotal']) ?></td><td><a class="text-danger" href="cart.php?remove=<?= $p['id'] ?>">Hapus</a></td></tr><?php endforeach; ?></tbody></table><button class="btn btn-outline-secondary">Perbarui Keranjang</button></div></form>
<div class="text-end mt-4"><h4>Total: <span class="price"><?= rupiah($total) ?></span></h4><a href="checkout.php" class="btn btn-primary btn-lg mt-2">Lanjut Checkout</a></div><?php endif; ?>
<?php require 'includes/footer.php'; ?>