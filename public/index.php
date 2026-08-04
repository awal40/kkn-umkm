<?php
/**
 * Halaman Publik — Landing Page & Katalog E-Commerce UMKM
 * UMKM Desa Bantarsari
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Search & Filter Query
$search   = trim($_GET['q'] ?? '');
$kategori = trim($_GET['kategori'] ?? ''); // 'produk', 'jasa', etc.

// Stat Counters
$countUmkm   = (int)$pdo->query("SELECT COUNT(*) FROM umkm WHERE status = 'aktif'")->fetchColumn();
$countProduk = (int)$pdo->query("SELECT COUNT(*) FROM produk p JOIN umkm u ON p.umkm_id = u.id WHERE u.status = 'aktif'")->fetchColumn();

// Query Produk/Jasa E-Commerce Grid
$sqlProduk = "
    SELECT p.*, u.nama_toko, u.nomor_wa, u.status AS status_umkm 
    FROM produk p 
    JOIN umkm u ON p.umkm_id = u.id 
    WHERE u.status = 'aktif'
";
$paramsProduk = [];

if (!empty($search)) {
    $sqlProduk .= " AND (p.nama_produk LIKE ? OR p.deskripsi LIKE ? OR u.nama_toko LIKE ?)";
    $like = '%' . $search . '%';
    $paramsProduk[] = $like;
    $paramsProduk[] = $like;
    $paramsProduk[] = $like;
}

if (!empty($kategori)) {
    if ($kategori === 'produk') {
        $sqlProduk .= " AND p.kategori_item = 'produk'";
    } elseif ($kategori === 'jasa') {
        $sqlProduk .= " AND p.kategori_item = 'jasa'";
    }
}

$sqlProduk .= " ORDER BY p.created_at DESC LIMIT 24";
$stmtP = $pdo->prepare($sqlProduk);
$stmtP->execute($paramsProduk);
$produkEcomList = $stmtP->fetchAll();

// Query List UMKM Lapak
if (!empty($search)) {
    $stmtU = $pdo->prepare("
        SELECT u.*, (SELECT COUNT(*) FROM produk WHERE umkm_id = u.id) AS jumlah_produk
        FROM umkm u 
        WHERE u.status = 'aktif' 
          AND (u.nama_toko LIKE ? OR u.alamat LIKE ?)
        ORDER BY u.nama_toko ASC
    ");
    $stmtU->execute(['%' . $search . '%', '%' . $search . '%']);
} else {
    $stmtU = $pdo->query("
        SELECT u.*, (SELECT COUNT(*) FROM produk WHERE umkm_id = u.id) AS jumlah_produk
        FROM umkm u 
        WHERE u.status = 'aktif' 
        ORDER BY u.nama_toko ASC
    ");
}
$umkmList = $stmtU->fetchAll();

$pageTitle = 'Landing Page & Katalog UMKM';
require_once __DIR__ . '/../includes/header.php';
?>

<!-- ===== TMDB-INSPIRED HERO LANDING PAGE ===== -->
<div class="tmdb-hero">
    <span class="hero-badge-tag">Desa Digital Bantarsari</span>
    <h1 class="tmdb-hero-title">Selamat Datang.</h1>
    <p class="tmdb-hero-subtitle">
        Jelajahi ratusan produk lokal unggulan, kuliner khas, dan jasa profesional karya warga Desa Bantarsari.
    </p>

    <!-- TMDB Embedded Search Form -->
    <form method="GET" action="" class="tmdb-search-form" id="form-search">
        <input type="text" 
               name="q" 
               class="tmdb-search-input" 
               placeholder="Cari produk, jasa, kerajinan, atau nama UMKM..." 
               value="<?= e($search) ?>"
               id="search-input">
        <?php if (!empty($kategori)): ?>
            <input type="hidden" name="kategori" value="<?= e($kategori) ?>">
        <?php endif; ?>
        <button type="submit" class="tmdb-search-btn" id="btn-search">Cari Katalog</button>
    </form>

    <!-- Stats Row Counter -->
    <div class="hero-stats-row">
        <div class="hero-stat-card">
            <div class="hero-stat-num"><?= str_pad($countUmkm, 2, '0', STR_PAD_LEFT) ?>+</div>
            <div class="hero-stat-desc">UMKM Terdaftar</div>
        </div>
        <div class="hero-stat-card">
            <div class="hero-stat-num"><?= str_pad($countProduk, 2, '0', STR_PAD_LEFT) ?>+</div>
            <div class="hero-stat-desc">Produk & Jasa</div>
        </div>
        <div class="hero-stat-card">
            <div class="hero-stat-num">100%</div>
            <div class="hero-stat-desc">Karya Warga Desa</div>
        </div>
    </div>
</div>

<!-- ===== CATEGORY FILTER PILLS ===== -->
<div class="category-filter-section">
    <div class="category-filter-pills">
        <a href="?<?= http_build_query(array_merge($_GET, ['kategori' => ''])) ?>" 
           class="cat-pill-btn <?= empty($kategori) ? 'active' : '' ?>">
           Semua Katalog
        </a>
        <a href="?<?= http_build_query(array_merge($_GET, ['kategori' => 'produk'])) ?>" 
           class="cat-pill-btn <?= $kategori === 'produk' ? 'active' : '' ?>">
           Produk
        </a>
        <a href="?<?= http_build_query(array_merge($_GET, ['kategori' => 'jasa'])) ?>" 
           class="cat-pill-btn <?= $kategori === 'jasa' ? 'active' : '' ?>">
           Jasa & Pelayanan
        </a>
    </div>
</div>

<?php if (!empty($search)): ?>
    <div style="margin-bottom: var(--space-md);">
        <p class="page-subtitle">
            Hasil pencarian "<?= e($search) ?>" — 
            <a href="/umkm-desa/public/" style="margin-left: var(--space-sm); font-size: 0.85rem; color: var(--merah-terrakota-atap);">× Hapus Filter</a>
        </p>
    </div>
<?php endif; ?>

<!-- ===== DIREKTORI LAPAK & TOKO UMKM DESA (FIRST) ===== -->
<div style="margin-bottom: var(--space-md);">
    <h2 class="section-title">DIREKTORI LAPAK & TOKO DESA BANTARSARI</h2>
</div>

<?php if (empty($umkmList)): ?>
    <div class="empty-state">
        <p>Belum ada UMKM yang terdaftar di Desa Bantarsari.</p>
    </div>
<?php else: ?>
    <div class="katalog-grid" id="katalog-grid" style="margin-bottom: var(--space-2xl);">
        <?php foreach ($umkmList as $i => $u): ?>
            <a href="/umkm-desa/public/umkm-detail.php?id=<?= $u['id'] ?>" class="umkm-card" id="umkm-card-<?= $u['id'] ?>">
                <!-- Foto Profil / Banner UMKM -->
                <div class="umkm-card-image-box">
                    <?php if (!empty($u['foto_profil'])): ?>
                        <img src="/umkm-desa/uploads/umkm/<?= e($u['foto_profil']) ?>" 
                             alt="<?= e($u['nama_toko']) ?>" 
                             class="umkm-card-img"
                             loading="lazy">
                    <?php else: ?>
                        <div class="img-placeholder" style="width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
                            <span style="font-size: 2.2rem; font-weight:800; color: var(--hijau-sawah);">
                                <?= e(mb_substr($u['nama_toko'], 0, 1)) ?>
                            </span>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="umkm-card-body">
                    <h2 class="umkm-card-nama"><?= e($u['nama_toko']) ?></h2>
                    <p style="font-size: 0.82rem; color: #666; margin-bottom: 6px;">Pemilik: <strong><?= e($u['nama_pemilik']) ?></strong></p>
                    
                    <!-- Deskripsi UMKM murni dari database -->
                    <?php if (!empty($u['deskripsi'])): ?>
                        <p class="umkm-card-alamat"><?= e(mb_substr($u['deskripsi'], 0, 90)) ?><?= mb_strlen($u['deskripsi']) > 90 ? '...' : '' ?></p>
                    <?php elseif (!empty($u['alamat'])): ?>
                        <p class="umkm-card-alamat"><?= e(mb_substr($u['alamat'], 0, 90)) ?><?= mb_strlen($u['alamat']) > 90 ? '...' : '' ?></p>
                    <?php endif; ?>
                    
                    <div class="umkm-card-meta">
                        <span class="umkm-card-count"><?= $u['jumlah_produk'] ?> produk/jasa terdaftar</span>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- ===== TMDB-STYLE POSTER CATALOG GRID (SECOND) ===== -->
<div style="margin-top: var(--space-2xl); margin-bottom: var(--space-md);">
    <h2 class="section-title">ETALASE KATALOG PRODUK & JASA</h2>
</div>

<?php if (empty($produkEcomList)): ?>
    <div class="empty-state">
        <p>Belum ada produk/jasa yang cocok dengan pencarian Anda.</p>
    </div>
<?php else: ?>
    <div class="tmdb-grid" id="tmdb-product-grid">
        <?php foreach ($produkEcomList as $p): ?>
            <?php 
                $waText = "Halo " . $p['nama_toko'] . ", saya tertarik membeli/bertanya tentang " . $p['nama_produk'] . " di Katalog UMKM Desa Bantarsari.";
                $waLink = "https://wa.me/" . formatNomorWA($p['nomor_wa']) . "?text=" . urlencode($waText);
                $fotoProduct = !empty($p['foto_item']) ? $p['foto_item'] : (!empty($p['foto']) ? $p['foto'] : '');
                $isJasa = ($p['kategori_item'] === 'jasa');
            ?>
            <div class="tmdb-card">
                <!-- TMDB Vertical Poster (2:3 Ratio) -->
                <div class="tmdb-poster-box">
                    <!-- Clean Pill Badge Top Left -->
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
                            <span style="font-size: 2.5rem; font-weight:800; color: var(--hijau-sawah);">
                                <?= e(mb_substr($p['nama_produk'], 0, 1)) ?>
                            </span>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- TMDB Card Body below Poster -->
                <div class="tmdb-card-content">
                    <h3 class="tmdb-card-title" title="<?= e($p['nama_produk']) ?>">
                        <a href="/umkm-desa/public/produk-detail.php?id=<?= $p['id'] ?>" style="color:inherit;">
                            <?= e($p['nama_produk']) ?>
                        </a>
                    </h3>
                    
                    <div class="tmdb-card-store">
                        UMKM: <?= e($p['nama_toko']) ?>
                    </div>

                    <div class="tmdb-card-price">
                        <?= $p['harga'] > 0 ? formatRupiah($p['harga']) : 'Hubungi UMKM' ?>
                    </div>

                    <div class="tmdb-card-actions">
                        <a href="/umkm-desa/public/produk-detail.php?id=<?= $p['id'] ?>" class="btn-card-detail">
                            Detail
                        </a>
                        <a href="<?= $waLink ?>" target="_blank" rel="noopener" class="btn-card-wa">
                            Chat WA
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>



<?php require_once __DIR__ . '/../includes/footer.php'; ?>

