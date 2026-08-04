<?php
/**
 * Halaman Publik — Detail UMKM
 * UMKM Desa Bantarsari
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);

// Ambil data UMKM
$stmt = $pdo->prepare("SELECT * FROM umkm WHERE id = ? AND status = 'aktif'");
$stmt->execute([$id]);
$umkm = $stmt->fetch();

if (!$umkm) {
    header('Location: /umkm-desa/public/');
    exit;
}

// Ambil produk/jasa UMKM ini
$stmtProduk = $pdo->prepare("SELECT * FROM produk WHERE umkm_id = ? ORDER BY kategori_item ASC, nama_produk ASC");
$stmtProduk->execute([$id]);
$produkList = $stmtProduk->fetchAll();

$pageTitle = $umkm['nama_toko'];
$hasMap = !empty($umkm['latitude']) && !empty($umkm['longitude']);

$extraHead = '';
if ($hasMap) {
    $extraHead = '
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
    ';
}

$waTokoText = "Halo " . $umkm['nama_toko'] . ", saya melihat profil toko Anda di Katalog UMKM Desa Bantarsari. Saya ingin bertanya seputar produk/jasa Anda.";
$waTokoLink = "https://wa.me/" . formatNomorWA($umkm['nomor_wa']) . "?text=" . urlencode($waTokoText);

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Breadcrumb -->
<nav class="breadcrumb" style="margin-bottom: var(--space-md);">
    <a href="/umkm-desa/public/">Katalog UMKM</a>
    <span class="breadcrumb-separator">›</span>
    <span><?= e($umkm['nama_toko']) ?></span>
</nav>

<!-- ===== MODERN EMERALD HERO MERCHANT HEADER ===== -->
<div class="umkm-hero-header">
    <!-- Photo / Avatar Box -->
    <div class="umkm-hero-photo-box">
        <?php if (!empty($umkm['foto_profil'])): ?>
            <img src="/umkm-desa/uploads/umkm/<?= e($umkm['foto_profil']) ?>" 
                 alt="<?= e($umkm['nama_toko']) ?>" 
                 class="umkm-hero-img">
        <?php else: ?>
            <span class="umkm-hero-placeholder"><?= e(mb_substr($umkm['nama_toko'], 0, 1)) ?></span>
        <?php endif; ?>
    </div>

    <!-- Store Info & WA Action -->
    <div class="umkm-hero-meta">
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
            <span class="badge badge--aktif">UMKM Aktif</span>
            <span style="font-size: 0.78rem; color: var(--krem-anyaman); opacity: 0.85;"><?= count($produkList) ?> Produk/Jasa</span>
        </div>
        <h1 class="umkm-hero-name"><?= e($umkm['nama_toko']) ?></h1>
        <p class="umkm-hero-owner">Pemilik Usaha: <strong><?= e($umkm['nama_pemilik']) ?></strong></p>
        
        <div style="margin-top: 0.75rem;">
            <a href="<?= $waTokoLink ?>" target="_blank" rel="noopener" class="btn-wa-hero">
                Hubungi UMKM via WhatsApp
            </a>
        </div>
    </div>
</div>

<!-- Floating Mobile WhatsApp CTA -->
<a href="<?= $waTokoLink ?>" target="_blank" rel="noopener" class="btn-wa-floating-mobile">
    <span>Chat UMKM WA</span>
</a>

<!-- ===== MAIN CONTENT LAYOUT ===== -->
<div class="umkm-detail-layout">
    <!-- Kolom Kiri: Info Detail & Deskripsi UMKM -->
    <div class="umkm-info-section">
        <div class="umkm-info-card">
            <h2 class="section-title" style="font-size: 1.15rem; margin-bottom: var(--space-md);">INFORMASI LAPAK UMKM</h2>
            
            <!-- Profil / Deskripsi Usaha jika ada -->
            <?php if (!empty($umkm['deskripsi'])): ?>
                <div class="umkm-desc-box">
                    <span class="umkm-info-label">Profil & Deskripsi Usaha</span>
                    <p style="margin: 0; line-height: 1.5; color: #333; font-size: 0.92rem;"><?= nl2br(e($umkm['deskripsi'])) ?></p>
                </div>
            <?php endif; ?>

            <div class="umkm-info-grid">
                <div class="umkm-info-item">
                    <span class="umkm-info-label">Nama Pemilik</span>
                    <span class="umkm-info-value"><?= e($umkm['nama_pemilik']) ?></span>
                </div>
                
                <div class="umkm-info-item">
                    <span class="umkm-info-label">WhatsApp</span>
                    <span class="umkm-info-value">
                        <a href="<?= $waTokoLink ?>" target="_blank" style="color: var(--hijau-sawah); font-weight:700; text-decoration: underline;">
                            <?= e($umkm['nomor_wa']) ?> ↗
                        </a>
                    </span>
                </div>
                
                <?php if (!empty($umkm['alamat'])): ?>
                <div class="umkm-info-item">
                    <span class="umkm-info-label">Alamat UMKM</span>
                    <span class="umkm-info-value"><?= nl2br(e($umkm['alamat'])) ?></span>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Peta Lokasi -->
            <?php if ($hasMap): ?>
                <div style="margin-top: var(--space-lg);">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: var(--space-sm);">
                        <h3 class="section-title" style="font-size: 1.05rem; margin-bottom: 0;">Lokasi Peta Lapak</h3>
                        <a href="https://www.google.com/maps/dir/?api=1&destination=<?= $umkm['latitude'] ?>,<?= $umkm['longitude'] ?>" 
                           target="_blank" rel="noopener" class="btn btn-outline" style="font-size: 0.8rem; padding: 4px 10px; text-decoration: none;">
                            🗺️ Petunjuk Arah ↗
                        </a>
                    </div>
                    <div id="map-lokasi" class="map-container" style="border-radius: 10px; height: 260px;"></div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Kolom Kanan: Katalog Produk/Jasa UMKM Ini -->
    <div>
        <h2 class="section-title" style="font-size: 1.15rem; margin-bottom: var(--space-md);">PRODUK & JASA UMKM INI (<?= count($produkList) ?>)</h2>
        
        <?php if (empty($produkList)): ?>
            <div class="empty-state">
                <p>Belum ada produk/jasa terdaftar untuk UMKM ini.</p>
            </div>
        <?php else: ?>
            <div class="tmdb-grid" style="grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem;">
                <?php foreach ($produkList as $p): ?>
                    <?php 
                        $waItemText = "Halo " . $umkm['nama_toko'] . ", saya tertarik membeli/bertanya tentang " . $p['nama_produk'] . " (Rp " . number_format($p['harga'], 0, ',', '.') . "). Apakah stok tersedia?";
                        $waItemLink = "https://wa.me/" . formatNomorWA($umkm['nomor_wa']) . "?text=" . urlencode($waItemText);
                        $fotoProduct = !empty($p['foto_item']) ? $p['foto_item'] : (!empty($p['foto']) ? $p['foto'] : '');
                        $isJasa = ($p['kategori_item'] === 'jasa');
                    ?>
                    <div class="tmdb-card">
                        <div class="tmdb-poster-box">
                            <span class="tmdb-top-badge <?= $isJasa ? 'badge-jasa-pill' : 'badge-produk-pill' ?>">
                                <?= $isJasa ? 'JASA' : 'PRODUK' ?>
                            </span>

                            <?php if (!empty($fotoProduct)): ?>
                                <img src="/umkm-desa/uploads/produk/<?= e($fotoProduct) ?>" 
                                     alt="<?= e($p['nama_produk']) ?>" 
                                     class="tmdb-poster-img" 
                                     loading="lazy">
                            <?php else: ?>
                                <div class="img-placeholder" style="width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
                                    <span style="font-size: 2rem; font-weight:800; color: var(--hijau-sawah);">
                                        <?= e(mb_substr($p['nama_produk'], 0, 1)) ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="tmdb-card-content">
                            <h3 class="tmdb-card-title" title="<?= e($p['nama_produk']) ?>">
                                <a href="/umkm-desa/public/produk-detail.php?id=<?= $p['id'] ?>" style="color:inherit;">
                                    <?= e($p['nama_produk']) ?>
                                </a>
                            </h3>

                            <div class="tmdb-card-price">
                                <?= $p['harga'] > 0 ? formatRupiah($p['harga']) : 'Hubungi UMKM' ?>
                            </div>

                            <div class="tmdb-card-actions">
                                <a href="/umkm-desa/public/produk-detail.php?id=<?= $p['id'] ?>" class="btn-card-detail">
                                    Detail
                                </a>
                                <a href="<?= $waItemLink ?>" target="_blank" rel="noopener" class="btn-card-wa">
                                    Chat WA
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if ($hasMap): ?>
<script src="/umkm-desa/public/assets/js/map-picker.js"></script>
<script>
    initMapReadonly('map-lokasi', <?= $umkm['latitude'] ?>, <?= $umkm['longitude'] ?>, '<?= e($umkm['nama_toko']) ?>');
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

