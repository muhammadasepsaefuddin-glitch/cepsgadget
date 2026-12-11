<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
require_admin();

$products = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$orders = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$customers = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn();

$pageTitle = 'Dashboard Admin';
require __DIR__.'/../includes/header.php';
?>

<style>
/* Mengubah background utama halaman agar tidak putih polos */
body {
    background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 50%, #dbeafe 100%) !important;
    background-attachment: fixed !important;
    min-height: 100vh;
}

.admin-hero {
    background: linear-gradient(120deg, #0f172a, #1e3a8a, #2563eb);
    color: white;
    border-radius: 20px;
    padding: 32px;
    margin-bottom: 28px;
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.2);
    position: relative;
    overflow: hidden;
}
.admin-hero::after {
    content: "";
    position: absolute;
    top: -40px;
    right: -40px;
    width: 180px;
    height: 180px;
    background: rgba(255, 255, 255, 0.08);
    border-radius: 50%;
}

.stat-card {
    border: 0;
    border-radius: 16px;
    color: white;
    padding: 24px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0, 0, 0, 0.18);
}
.stat-blue { background: linear-gradient(135deg, #1d4ed8, #3b82f6); }
.stat-purple { background: linear-gradient(135deg, #6d28d9, #8b5cf6); }
.stat-orange { background: linear-gradient(135deg, #c2410c, #f97316); }

.stat-icon {
    font-size: 34px;
    opacity: 0.85;
}
.stat-number {
    font-size: 34px;
    font-weight: 800;
    line-height: 1.2;
}

/* Container bagian menu dibuat berwarna soft slate/navy transparan */
.dashboard-section {
    background: rgba(241, 245, 249, 0.85);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.7);
    border-radius: 20px;
    padding: 26px;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
}

/* Card menu diberi aksen tint warna lembut (tidak putih polos) */
.admin-menu-card {
    border: 1px solid #cbd5e1;
    border-radius: 16px;
    padding: 24px;
    height: 100%;
    transition: all 0.25s ease;
}
.admin-menu-card.card-blue {
    background: linear-gradient(180deg, #eff6ff 0%, #dbeafe 100%);
    border-color: #bfdbfe;
}
.admin-menu-card.card-purple {
    background: linear-gradient(180deg, #f5f3ff 0%, #ede9fe 100%);
    border-color: #ddd6fe;
}
.admin-menu-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 24px rgba(20, 33, 61, 0.12);
}

.menu-icon {
    width: 54px;
    height: 54px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    font-size: 26px;
    margin-bottom: 16px;
}
.icon-blue { background: #2563eb; color: #ffffff; box-shadow: 0 4px 10px rgba(37, 99, 235, 0.3); }
.icon-purple { background: #7c3aed; color: #ffffff; box-shadow: 0 4px 10px rgba(124, 58, 237, 0.3); }
</style>

<!-- HEADER DASHBOARD -->
<div class="admin-hero">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold mb-2">Dashboard Admin</h2>
            <p class="mb-0 text-white-50">
                Selamat datang di panel pengelolaan <strong class="text-white">CEPS GADGET</strong>.
                Kelola produk, pesanan, dan pelanggan dengan mudah.
            </p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <span class="badge bg-white text-dark px-3 py-2 rounded-pill shadow-sm">
                <i class="bi bi-shield-check text-primary me-1"></i> Administrator
            </span>
        </div>
    </div>
</div>

<!-- STATISTIK -->
<h5 class="fw-bold text-dark mb-3">Ringkasan Toko</h5>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="stat-card stat-blue">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-white-50 fw-semibold small text-uppercase">Total Produk</div>
                    <div class="stat-number"><?= $products ?></div>
                    <small class="text-white-50">Produk terdaftar</small>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card stat-purple">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-white-50 fw-semibold small text-uppercase">Total Pesanan</div>
                    <div class="stat-number"><?= $orders ?></div>
                    <small class="text-white-50">Pesanan pelanggan</small>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card stat-orange">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-white-50 fw-semibold small text-uppercase">Total Pelanggan</div>
                    <div class="stat-number"><?= $customers ?></div>
                    <small class="text-white-50">Pengguna terdaftar</small>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- MENU PENGELOLAAN -->
<div class="dashboard-section mb-4">
    <div class="mb-4">
        <h5 class="fw-bold text-dark mb-1">Pengelolaan Toko</h5>
        <p class="text-secondary mb-0">
            Pilih menu untuk mengelola kebutuhan toko CEPS GADGET.
        </p>
    </div>

    <div class="row g-3">

        <!-- KELOLA PRODUK -->
        <div class="col-md-6">
            <div class="admin-menu-card card-blue">
                <div class="menu-icon icon-blue">
                    <i class="bi bi-phone"></i>
                </div>
                <h5 class="fw-bold text-dark">Kelola Produk</h5>
                <p class="text-secondary">
                    Tambahkan produk gadget, ubah informasi produk,
                    atur harga dan stok, serta unggah foto produk.
                </p>
                <a href="products.php" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-box-seam me-1"></i> Kelola Produk & Foto
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <!-- KELOLA PESANAN -->
        <div class="col-md-6">
            <div class="admin-menu-card card-purple">
                <div class="menu-icon icon-purple">
                    <i class="bi bi-cart-check"></i>
                </div>
                <h5 class="fw-bold text-dark">Kelola Pesanan</h5>
                <p class="text-secondary">
                    Lihat pesanan pelanggan, periksa detail transaksi,
                    dan perbarui status pesanan.
                </p>
                <a href="orders.php" class="btn btn-dark rounded-pill px-4">
                    <i class="bi bi-receipt me-1"></i> Kelola Pesanan
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

    </div>
</div>

<?php require __DIR__.'/../includes/footer.php'; ?>