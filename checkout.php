<?php
require_once 'config/database.php';require_once 'includes/functions.php';require_login();
$cart=$_SESSION['cart']??[];if(!$cart){header('Location: cart.php');exit;}
$ids=array_keys($cart);$marks=implode(',',array_fill(0,count($ids),'?'));$st=$pdo->prepare("SELECT * FROM products WHERE id IN ($marks) AND is_active=1");$st->execute($ids);$items=$st->fetchAll();$total=0;foreach($items as $p){$total+=(int)$cart[$p['id']]*(float)$p['price'];}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $address=trim($_POST['address']??'');$payment=$_POST['payment']??'Transfer Bank';
 if($address==='')$error='Alamat pengiriman wajib diisi.';
 elseif(!in_array($payment,['Transfer Bank','COD'],true))$error='Metode pembayaran tidak valid.';
 else{
  try{$pdo->beginTransaction();$code='CG'.date('ymd').strtoupper(bin2hex(random_bytes(3)));
   $ins=$pdo->prepare("INSERT INTO orders(user_id,order_code,total_amount,payment_method,shipping_address) VALUES(?,?,?,?,?)");
   $ins->execute([current_user()['id'],$code,$total,$payment,$address]);$orderId=$pdo->lastInsertId();
   $line=$pdo->prepare("INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) VALUES(?,?,?,?,?,?)");
   $stock=$pdo->prepare("UPDATE products SET stock=stock-? WHERE id=? AND stock>=?");
   foreach($items as $p){$qty=(int)$cart[$p['id']];$stock->execute([$qty,$p['id'],$qty]);if($stock->rowCount()!==1)throw new Exception('Stok '.$p['name'].' tidak mencukupi.');$line->execute([$orderId,$p['id'],$p['name'],$qty,$p['price'],$qty*$p['price']]);}
   $pdo->commit();unset($_SESSION['cart']);set_flash('Pesanan berhasil dibuat. Kode pesanan: '.$code);header('Location: my-orders.php');exit;
  }catch(Throwable $ex){if($pdo->inTransaction())$pdo->rollBack();$error=$ex->getMessage();}
 }
}
$pageTitle='Checkout';require 'includes/header.php';
?>
<h1 class="section-title mb-4">Checkout</h1><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<div class="row g-4"><div class="col-lg-7"><form method="post" class="content-card p-4"><label class="form-label">Alamat Pengiriman</label><textarea name="address" class="form-control mb-3" rows="4" required><?= e($_POST['address']??'') ?></textarea><label class="form-label">Metode Pembayaran</label><select class="form-select mb-3" name="payment"><option>Transfer Bank</option><option>COD</option></select><button class="btn btn-primary btn-lg">Buat Pesanan</button></form></div><div class="col-lg-5"><div class="content-card p-4"><h5>Ringkasan Pesanan</h5><?php foreach($items as $p): ?><div class="d-flex justify-content-between py-2 border-bottom"><span><?= e($p['name']) ?> × <?= (int)$cart[$p['id']] ?></span><strong><?= rupiah($p['price']*$cart[$p['id']]) ?></strong></div><?php endforeach; ?><h5 class="text-end mt-3">Total <?= rupiah($total) ?></h5></div></div></div>
<?php require 'includes/footer.php'; ?>