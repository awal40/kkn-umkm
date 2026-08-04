<?php
/**
 * Admin — Daftar UMKM
 */

require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

// Ambil semua UMKM
$stmt = $pdo->query("SELECT id, nama_toko, nama_pemilik, nomor_wa, status, foto_profil, created_at FROM umkm ORDER BY created_at DESC");
$umkmList = $stmt->fetchAll();

$pageTitle = 'Kelola UMKM';
$isAdmin   = true;
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="admin-header">
    <h1 class="page-title">KELOLA UMKM</h1>
    <p class="page-subtitle">Kelola data UMKM Desa Bantarsari</p>
</div>

<div class="admin-toolbar">
    <span class="page-subtitle"><?= count($umkmList) ?> UMKM terdaftar</span>
    <a href="/umkm-desa/admin/umkm/create.php" class="btn btn--primary" id="btn-tambah-umkm">+ Tambah UMKM</a>
</div>

<?php if (empty($umkmList)): ?>
    <div class="empty-state">
        <p>Belum ada data UMKM. <a href="/umkm-desa/admin/umkm/create.php">Tambah UMKM pertama</a></p>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="data-table" id="table-umkm">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama UMKM</th>
                    <th>Pemilik</th>
                    <th>No. WA</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($umkmList as $i => $u): ?>
                <tr>
                    <td data-label="No" data-mono><?= $i + 1 ?></td>
                    <td data-label="Nama UMKM"><?= e($u['nama_toko']) ?></td>
                    <td data-label="Pemilik"><?= e($u['nama_pemilik']) ?></td>
                    <td data-label="No. WA" data-mono><?= e($u['nomor_wa']) ?></td>
                    <td data-label="Status">
                        <span class="badge badge--<?= $u['status'] === 'aktif' ? 'aktif' : 'nonaktif' ?>">
                            <?= e($u['status']) ?>
                        </span>
                    </td>
                    <td data-label="Aksi">
                        <a href="/umkm-desa/admin/umkm/edit.php?id=<?= $u['id'] ?>" class="btn btn--small btn--secondary">Edit</a>
                        <a href="/umkm-desa/admin/umkm/delete.php?id=<?= $u['id'] ?>" 
                           class="btn btn--small btn--danger"
                           onclick="return confirm('Yakin hapus UMKM \'<?= e($u['nama_toko']) ?>\'? Semua produk terkait juga akan terhapus.')">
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
