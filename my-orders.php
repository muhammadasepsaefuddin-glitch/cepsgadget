<?php
require_once 'config/database.php';require_once 'includes/functions.php';require_login();
$st=$pdo->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");$st->execute([current_user()['id']]);$orders=$st->fetchAll();
$pageTitle='Pesanan Saya';require 'includes/header.php';?>
<h1 class="section-title mb-4">Pesanan Saya</h1><div class="content-card p-3 table-responsive"><table class="table align-middle"><thead><tr><th>Kode</th><th>Tanggal</th><th>Total</th><th>Pembayaran</th><th>Status</th></tr></thead><tbody><?php foreach($orders as $o): ?><tr><td><?= e($o['order_code']) ?></td><td><?= e($o['created_at']) ?></td><td><?= rupiah($o['total_amount']) ?></td><td><?= e($o['payment_method']) ?></td><td><span class="badge text-bg-primary"><?= e($o['status']) ?></span></td></tr><?php endforeach; ?></tbody></table><?php if(!$orders): ?><p class="text-secondary text-center">Belum ada pesanan.</p><?php endif; ?></div>
<?php require 'includes/footer.php'; ?>