<?php
/**
 * Halaman Publik — Detail Produk/Jasa
 * UMKM Desa Bantarsari
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);

// Ambil data produk + data UMKM pemilik
$stmt = $pdo->prepare("
    SELECT p.*, u.nama_toko, u.nama_pemilik, u.nomor_wa, u.id AS umkm_id_ref
    FROM produk p
    JOIN umkm u ON p.umkm_id = u.id
    WHERE p.id = ? AND u.status = 'aktif'
");
$stmt->execute([$id]);
$produk = $stmt->fetch();

if (!$produk) {
    header('Location: /umkm-desa/public/');
    exit;
}

// Generate link WA — cek apakah nomor WA valid
$nomorWAFormatted = formatNomorWA($produk['nomor_wa'] ?? '');
$hasWA = !empty($nomorWAFormatted);
$linkWA = '';
if ($hasWA) {
    $waMessage = "Halo " . $produk['nama_toko'] . ", saya ingin bertanya/membeli produk '" . $produk['nama_produk'] . "' (Rp " . number_format($produk['harga'], 0, ',', '.') . ") yang ada di Katalog Desa Bantarsari.";
    $linkWA = "https://wa.me/" . $nomorWAFormatted . "?text=" . urlencode($waMessage);
}

$pageTitle = $produk['nama_produk'];
require_once __DIR__ . '/../includes/header.php';
?>

<div class="has-sticky-btn">

<!-- Breadcrumb -->
<nav class="breadcrumb">
    <a href="/umkm-desa/public/">Katalog</a>
    <span class="breadcrumb-separator">›</span>
    <a href="/umkm-desa/public/umkm-detail.php?id=<?= $produk['umkm_id'] ?>"><?= e($produk['nama_toko']) ?></a>
    <span class="breadcrumb-separator">›</span>
    <span><?= e($produk['nama_produk']) ?></span>
</nav>

<!-- ===== PRODUK DETAIL 2-COLUMN LAYOUT ===== -->
<div class="produk-detail-wrapper">
    <!-- Kolom Kiri: Foto Produk Proporsional (Bounded Box) -->
    <div class="produk-detail-img-box">
        <?php 
        $fotoProduct = !empty($produk['foto_item']) ? $produk['foto_item'] : (!empty($produk['foto']) ? $produk['foto'] : '');
        ?>
        <?php if (!empty($fotoProduct)): ?>
            <img src="/umkm-desa/uploads/produk/<?= e($fotoProduct) ?>" 
                 alt="<?= e($produk['nama_produk']) ?>" 
                 class="produk-detail-image">
        <?php else: ?>
            <div class="img-placeholder" style="width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
                <span style="font-size: 3rem; font-weight:800; color: var(--hijau-sawah);">
                    <?= e(mb_substr($produk['nama_produk'], 0, 1)) ?>
                </span>
            </div>
        <?php endif; ?>
    </div>

    <!-- Kolom Kanan: Detail Informasi & WA CTA -->
    <div class="produk-detail-info-col">
        <!-- Badge Kategori -->
        <div style="margin-bottom: var(--space-xs);">
            <span class="ecommerce-badge <?= $produk['kategori_item'] === 'jasa' ? 'badge-jasa' : 'badge-produk' ?>" style="position:static;">
                <?= strtoupper(e($produk['kategori_item'])) ?>
            </span>
        </div>

        <!-- Nama Produk -->
        <h1 class="produk-detail-nama"><?= e($produk['nama_produk']) ?></h1>

        <!-- Harga -->
        <div class="produk-detail-harga">
            <?= $produk['harga'] > 0 ? formatRupiah($produk['harga']) : 'Hubungi UMKM' ?>
        </div>

        <!-- Card UMKM Pemilik -->
        <div class="produk-detail-umkm-card">
            <div>
                <span style="font-size: 0.78rem; color: #666; text-transform: uppercase; letter-spacing:0.04em;">Disediakan Oleh:</span>
                <div style="font-weight: 700; font-size: 1.05rem; color: var(--hijau-sawah);">
                    <?= e($produk['nama_toko']) ?>
                </div>
                <div style="font-size: 0.85rem; color: #556b5a;">
                    Pemilik: <?= e($produk['nama_pemilik']) ?>
                </div>
            </div>
            <a href="/umkm-desa/public/umkm-detail.php?id=<?= $produk['umkm_id'] ?>" class="btn-card-detail" style="padding: 8px 14px;">
                Kunjungi Lapak ↗
            </a>
        </div>

        <!-- Deskripsi Produk -->
        <?php if (!empty($produk['deskripsi'])): ?>
            <div class="produk-detail-deskripsi-box">
                <strong style="display:block; margin-bottom: 4px; color: var(--hijau-sawah);">Deskripsi & Catatan:</strong>
                <?= nl2br(e($produk['deskripsi'])) ?>
            </div>
        <?php endif; ?>

        <!-- Tombol WhatsApp Purchase -->
        <div style="margin-top: auto;">
            <?php if ($hasWA): ?>
            <a href="<?= e($linkWA) ?>" 
               target="_blank" 
               rel="noopener noreferrer"
               class="btn-wa-direct" 
               style="width: 100%; justify-content: center; font-size: 1.05rem; padding: 14px 20px;">
                💬 Beli / Tanya via WhatsApp
            </a>
            <?php else: ?>
            <p style="text-align:center; color:#888; font-size:0.9rem;">Hubungi penjual melalui alamat toko.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

</div><!-- /.has-sticky-btn -->

<!-- Tombol WhatsApp STICKY (mobile only) -->
<?php if ($hasWA): ?>
<a href="<?= e($linkWA) ?>" 
   target="_blank" 
   rel="noopener noreferrer"
   class="btn-wa-floating-mobile">
    💬 Chat WA Penjual
</a>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

