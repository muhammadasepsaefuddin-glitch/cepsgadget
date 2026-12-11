# CEPS GADGET — E-commerce B2C

Website toko elektronik berbasis PHP Native, MySQL/MariaDB, Bootstrap 5, dan XAMPP.

## Fitur
- Katalog produk, pencarian, filter kategori, dan detail produk.
- Registrasi dan login pelanggan (B2C saja).
- Keranjang belanja dan checkout.
- Riwayat pesanan pelanggan.
- Dashboard admin untuk mengelola produk, stok, foto produk, dan status pesanan.
- Setiap produk dapat memiliki satu foto sendiri.

## Instalasi XAMPP
1. Ekstrak folder `ceps-gadget` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih Import dan impor `database/ceps_gadget.sql`. SQL membuat database `ceps_gadget` otomatis.
5. Pastikan `config/database.php` sesuai konfigurasi MySQL. Default XAMPP: host `localhost`, user `root`, password kosong.
6. Buka `http://localhost/ceps-gadget/setup_admin.php` satu kali untuk membuat admin.
7. Login di `http://localhost/ceps-gadget/login.php`.
   - Email: `admin@cepsgadget.test`
   - Password awal: `Admin123!`
8. Hapus file `setup_admin.php` setelah admin berhasil dibuat.
9. Buka `http://localhost/ceps-gadget/`.

## Cara menambahkan satu foto untuk setiap produk
1. Login menggunakan akun admin.
2. Buka menu Admin > Kelola Produk.
3. Klik Tambah Produk atau Edit pada produk yang sudah ada.
4. Pada bagian Foto Produk, klik Choose File/Pilih File.
5. Pilih satu foto yang sesuai dengan produk tersebut.
6. Klik Simpan Produk.
7. Foto otomatis tampil pada beranda, katalog, dan halaman detail produk.

Foto disimpan di `assets/images/products/`, sedangkan database menyimpan alamat file pada kolom `products.image_path`. Format yang diterima JPG/JPEG, PNG, WEBP dengan ukuran maksimal 3 MB. Mengunggah foto baru saat edit akan mengganti foto lama.

## Catatan
- Ini adalah aplikasi demo lokal. Pembayaran transfer/COD hanya dicatat sebagai pilihan, belum terhubung ke payment gateway.
- Pengiriman belum terhubung ke API kurir.
- Untuk penggunaan online, wajib menambahkan HTTPS, CSRF protection, rate limiting, dan konfigurasi keamanan server.
