<?php
/**
 * Dashboard Admin — UMKM Desa Bantarsari
 */

require_once __DIR__ . '/../includes/auth.php';
requireLogin();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Hitung statistik
$totalUmkm     = $pdo->query("SELECT COUNT(*) FROM umkm")->fetchColumn();
$totalUmkmAktif = $pdo->query("SELECT COUNT(*) FROM umkm WHERE status = 'aktif'")->fetchColumn();
$totalProduk   = $pdo->query("SELECT COUNT(*) FROM produk")->fetchColumn();
$totalJasa     = $pdo->query("SELECT COUNT(*) FROM produk WHERE kategori_item = 'jasa'")->fetchColumn();

// UMKM terbaru (5 terakhir)
$umkmTerbaru = $pdo->query("SELECT id, nama_toko, nama_pemilik, status, created_at FROM umkm ORDER BY created_at DESC LIMIT 5")->fetchAll();

$pageTitle = 'Dashboard Admin';
$isAdmin   = true;
require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-header">
    <h1 class="page-title">DASHBOARD</h1>
    <p class="page-subtitle">Selamat datang, <?= e($_SESSION['admin_username'] ?? 'Admin') ?></p>
</div>

<!-- Statistik -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-number" data-mono><?= $totalUmkm ?></div>
        <div class="stat-label">Total UMKM</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" data-mono><?= $totalUmkmAktif ?></div>
        <div class="stat-label">UMKM Aktif</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" data-mono><?= $totalProduk ?></div>
        <div class="stat-label">Total Produk</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" data-mono><?= $totalJasa ?></div>
        <div class="stat-label">Total Jasa</div>
    </div>
</div>

<!-- Quick Actions -->
<div class="admin-section">
    <h2 class="section-title">Aksi Cepat</h2>
    <div class="quick-actions">
        <a href="/umkm-desa/admin/umkm/create.php" class="btn btn--primary" id="btn-tambah-umkm">+ Tambah UMKM</a>
        <a href="/umkm-desa/admin/produk/create.php" class="btn btn--secondary" id="btn-tambah-produk">+ Tambah Produk/Jasa</a>
    </div>
</div>

<!-- UMKM Terbaru -->
<div class="admin-section">
    <h2 class="section-title">UMKM Terbaru</h2>
    
    <?php if (empty($umkmTerbaru)): ?>
        <div class="empty-state">
            <p>Belum ada data UMKM. <a href="/umkm-desa/admin/umkm/create.php">Tambah UMKM pertama</a></p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama UMKM</th>
                        <th>Pemilik</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($umkmTerbaru as $u): ?>
                    <tr>
                        <td data-label="Nama UMKM"><?= e($u['nama_toko']) ?></td>
                        <td data-label="Pemilik"><?= e($u['nama_pemilik']) ?></td>
                        <td data-label="Status">
                            <span class="badge badge--<?= $u['status'] === 'aktif' ? 'aktif' : 'nonaktif' ?>">
                                <?= e($u['status']) ?>
                            </span>
                        </td>
                        <td data-label="Tanggal" data-mono><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                        <td data-label="Aksi">
                            <a href="/umkm-desa/admin/umkm/edit.php?id=<?= $u['id'] ?>" class="btn btn--small btn--secondary">Edit</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
