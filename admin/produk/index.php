<?php
/**
 * Admin — Daftar Produk/Jasa
 */

require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

// Ambil semua produk + nama toko UMKM
$stmt = $pdo->query("
    SELECT p.*, u.nama_toko 
    FROM produk p 
    JOIN umkm u ON p.umkm_id = u.id 
    ORDER BY p.created_at DESC
");
$produkList = $stmt->fetchAll();

$pageTitle = 'Kelola Produk/Jasa';
$isAdmin   = true;
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="admin-header">
    <h1 class="page-title">KELOLA PRODUK / JASA</h1>
    <p class="page-subtitle">Kelola produk dan jasa dari seluruh UMKM</p>
</div>

<div class="admin-toolbar">
    <span class="page-subtitle"><?= count($produkList) ?> item terdaftar</span>
    <a href="/umkm-desa/admin/produk/create.php" class="btn btn--primary" id="btn-tambah-produk">+ Tambah Produk/Jasa</a>
</div>

<?php if (empty($produkList)): ?>
    <div class="empty-state">
        <p>Belum ada data produk/jasa. <a href="/umkm-desa/admin/produk/create.php">Tambah produk pertama</a></p>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="data-table" id="table-produk">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk/Jasa</th>
                    <th>UMKM</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produkList as $i => $p): ?>
                <tr>
                    <td data-label="No" data-mono><?= $i + 1 ?></td>
                    <td data-label="Nama"><?= e($p['nama_produk']) ?></td>
                    <td data-label="UMKM"><?= e($p['nama_toko']) ?></td>
                    <td data-label="Kategori">
                        <span class="produk-kategori-badge produk-kategori-badge--<?= $p['kategori_item'] ?>">
                            <?= e($p['kategori_item']) ?>
                        </span>
                    </td>
                    <td data-label="Harga" data-mono>
                        <?= $p['harga_tampil'] ? e($p['harga_tampil']) : formatRupiah($p['harga']) ?>
                    </td>
                    <td data-label="Aksi">
                        <a href="/umkm-desa/admin/produk/edit.php?id=<?= $p['id'] ?>" class="btn btn--small btn--secondary">Edit</a>
                        <a href="/umkm-desa/admin/produk/delete.php?id=<?= $p['id'] ?>" 
                           class="btn btn--small btn--danger"
                           onclick="return confirm('Yakin hapus produk \'<?= e($p['nama_produk']) ?>\'?')">
                            Hapus
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
