<?php
$host = 'localhost';
$dbname = 'ceps_gadget';
$username = 'root';
$password = '';
try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    die('Koneksi database gagal. Periksa MySQL dan konfigurasi config/database.php. Detail: ' . htmlspecialchars($e->getMessage()));
}
