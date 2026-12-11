<?php
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../includes/functions.php';require_admin();
$id=(int)($_GET['id']??0);$editing=$id>0;$st=$pdo->prepare("SELECT * FROM products WHERE id=?");$st->execute([$id]);$product=$editing?$st->fetch():null;if($editing&&!$product){exit('Produk tidak ditemukan.');}
$data=$product?:['name'=>'','category'=>'','description'=>'','price'=>'','stock'=>0,'icon'=>'bi-box','is_active'=>1,'image_path'=>null];$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??'');$category=trim($_POST['category']??'');$description=trim($_POST['description']??'');$price=(float)($_POST['price']??0);$stock=max(0,(int)($_POST['stock']??0));$active=isset($_POST['is_active'])?1:0;$icon=trim($_POST['icon']??'bi-box');$imagePath=$data['image_path'];
 if($name===''||$category===''||$price<=0)$error='Nama, kategori, dan harga wajib diisi dengan benar.';
 if(!$error&&!empty($_FILES['product_image']['name'])){
  $f=$_FILES['product_image'];if($f['error']!==UPLOAD_ERR_OK)$error='Upload foto gagal.';
  elseif($f['size']>3*1024*1024)$error='Ukuran foto maksimal 3 MB.';
  else{$finfo=new finfo(FILEINFO_MIME_TYPE);$mime=$finfo->file($f['tmp_name']);$allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];if(!isset($allowed[$mime])||!getimagesize($f['tmp_name']))$error='Format foto harus JPG, PNG, atau WEBP.';
   else{$dir=__DIR__.'/../assets/images/products/';if(!is_dir($dir))mkdir($dir,0755,true);$filename=bin2hex(random_bytes(12)).'.'.$allowed[$mime];if(move_uploaded_file($f['tmp_name'],$dir.$filename)){$old=$imagePath;$imagePath='assets/images/products/'.$filename;if($old&&is_file(__DIR__.'/../'.$old))unlink(__DIR__.'/../'.$old);}else $error='Tidak dapat menyimpan foto.';}
  }
 }
 if(!$error){if($editing){$sql="UPDATE products SET name=?,category=?,description=?,price=?,stock=?,icon=?,is_active=?,image_path=? WHERE id=?";$pdo->prepare($sql)->execute([$name,$category,$description,$price,$stock,$icon,$active,$imagePath,$id]);}else{$sql="INSERT INTO products(name,category,description,price,stock,icon,is_active,image_path) VALUES(?,?,?,?,?,?,?,?)";$pdo->prepare($sql)->execute([$name,$category,$description,$price,$stock,$icon,$active,$imagePath]);}set_flash('Data produk berhasil disimpan.');header('Location: products.php');exit;}
 $data=array_merge($data,compact('name','category','description','price','stock','icon'));$data['image_path']=$imagePath;
}
$pageTitle=$editing?'Edit Produk':'Tambah Produk';require __DIR__.'/../includes/header.php';?>
<div class="row justify-content-center"><div class="col-lg-8"><div class="content-card p-4"><h1 class="section-title mb-4"><?= $editing?'Edit':'Tambah' ?> Produk</h1><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data"><div class="row g-3">
<div class="col-md-8"><label class="form-label">Nama Produk *</label><input class="form-control" name="name" value="<?= e($data['name']) ?>" required></div>
<div class="col-md-4"><label class="form-label">Kategori *</label><input class="form-control" name="category" value="<?= e($data['category']) ?>" placeholder="Smartphone" required></div>
<div class="col-md-4"><label class="form-label">Harga (Rp) *</label><input class="form-control" type="number" name="price" min="1" value="<?= e($data['price']) ?>" required></div>
<div class="col-md-4"><label class="form-label">Stok</label><input class="form-control" type="number" name="stock" min="0" value="<?= e($data['stock']) ?>"></div>
<div class="col-md-4"><label class="form-label">Ikon cadangan</label><input class="form-control" name="icon" value="<?= e($data['icon']) ?>"></div>
<div class="col-12"><label class="form-label">Deskripsi</label><textarea class="form-control" name="description" rows="3"><?= e($data['description']) ?></textarea></div>
<div class="col-12"><label class="form-label">Foto Produk (1 foto per produk)</label><input class="form-control" type="file" name="product_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"><div class="form-text">Format JPG, PNG, WEBP. Maksimal 3 MB. Foto lama akan diganti jika mengunggah foto baru.</div></div>
<?php if(product_image($data['image_path'])): ?><div class="col-12"><div class="small text-secondary mb-2">Foto saat ini</div><img src="../<?= e($data['image_path']) ?>" style="width:180px;height:180px;object-fit:cover;border-radius:12px"></div><?php endif; ?>
<div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" id="active" <?= $data['is_active']?'checked':'' ?>><label class="form-check-label" for="active">Produk aktif dan tampil di toko</label></div></div>
<div class="col-12"><button class="btn btn-primary">Simpan Produk</button> <a class="btn btn-outline-secondary" href="products.php">Kembali</a></div>
</div></form></div></div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>