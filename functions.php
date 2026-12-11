<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function rupiah($v) { return 'Rp ' . number_format((float)$v, 0, ',', '.'); }
function current_user() { return $_SESSION['user'] ?? null; }
function require_login() {
    if (!current_user()) { header('Location: login.php'); exit; }
}
function require_admin() {
    require_login();
    if (current_user()['role'] !== 'admin') { http_response_code(403); exit('Akses ditolak.'); }
}
function cart_count() {
    return array_sum($_SESSION['cart'] ?? []);
}
function product_image($path) {
    if ($path && is_file(__DIR__ . '/../' . $path)) return $path;
    return null;
}
function set_flash($message) { $_SESSION['flash'] = $message; }
function show_flash() {
    if (!empty($_SESSION['flash'])) {
        echo '<div class="alert alert-info alert-dismissible fade show">'.e($_SESSION['flash']).'<button class="btn-close" data-bs-dismiss="alert"></button></div>';
        unset($_SESSION['flash']);
    }
}
