<?php
/**
 * Admin — Hapus Produk/Jasa
 */

require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT nama_produk, foto FROM produk WHERE id = ?");
$stmt->execute([$id]);
$produk = $stmt->fetch();

if (!$produk) {
    $_SESSION['flash_error'] = 'Produk tidak ditemukan.';
    header('Location: /umkm-desa/admin/produk/');
    exit;
}

// Hapus file foto
hapusFotoLama('uploads/produk', $produk['foto']);

// Hapus dari database
$stmt = $pdo->prepare("DELETE FROM produk WHERE id = ?");
$stmt->execute([$id]);

$_SESSION['flash_success'] = 'Produk "' . $produk['nama_produk'] . '" berhasil dihapus.';
header('Location: /umkm-desa/admin/produk/');
exit;
