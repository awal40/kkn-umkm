<?php
/**
 * Standalone Seed Guard Helper untuk Playwright E2E Tests
 * Memastikan minimal 1 UMKM dan 1 produk aktif ada di database sebelum test berjalan.
 */

require_once __DIR__ . '/../../../config/database.php';

try {
    $countUmkm = (int)$pdo->query("SELECT COUNT(*) FROM umkm")->fetchColumn();
    if ($countUmkm === 0) {
        $pdo->exec("
            INSERT INTO umkm (nama_toko, nama_pemilik, nomor_wa, deskripsi, alamat, status) 
            VALUES ('Toko Berkah Utama', 'Pak Haji', '081234567890', 'Toko kelontong desa', 'Jl. Desa No. 1', 'aktif')
        ");
        $uId = $pdo->lastInsertId();

        $pdo->exec("
            INSERT INTO produk (umkm_id, kategori_item, nama_produk, harga, deskripsi) 
            VALUES ($uId, 'produk', 'Keripik Singkong Gurih', 15000, 'Keripik olahan warga')
        ");
        echo "AUTO_SEED_SUCCESS";
    } else {
        echo "SEED_EXISTS";
    }
} catch (Exception $e) {
    echo "SEED_ERROR: " . $e->getMessage();
}
