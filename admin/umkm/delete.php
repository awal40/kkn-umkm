<?php
/**
 * Admin — Hapus UMKM
 */

require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);

// Ambil data UMKM untuk hapus foto
$stmt = $pdo->prepare("SELECT nama_toko, foto_profil FROM umkm WHERE id = ?");
$stmt->execute([$id]);
$umkm = $stmt->fetch();

if (!$umkm) {
    $_SESSION['flash_error'] = 'UMKM tidak ditemukan.';
    header('Location: /umkm-desa/admin/umkm/');
    exit;
}

// Ambil semua foto produk terkait untuk dihapus dari disk
$stmtProduk = $pdo->prepare("SELECT foto FROM produk WHERE umkm_id = ?");
$stmtProduk->execute([$id]);
$produkFotos = $stmtProduk->fetchAll();

// Hapus file foto produk
foreach ($produkFotos as $p) {
    hapusFotoLama('uploads/produk', $p['foto']);
}

// Hapus file foto profil UMKM
hapusFotoLama('uploads/umkm', $umkm['foto_profil']);

// Hapus dari database (CASCADE akan hapus produk terkait)
$stmt = $pdo->prepare("DELETE FROM umkm WHERE id = ?");
$stmt->execute([$id]);

$_SESSION['flash_success'] = 'UMKM "' . $umkm['nama_toko'] . '" berhasil dihapus.';
header('Location: /umkm-desa/admin/umkm/');
exit;
