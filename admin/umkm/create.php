<?php
/**
 * Admin — Tambah UMKM
 */

require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan validasi input
    $nama_toko    = trim($_POST['nama_toko'] ?? '');
    $nama_pemilik = trim($_POST['nama_pemilik'] ?? '');
    $nomor_wa     = trim($_POST['nomor_wa'] ?? '');
    $deskripsi    = trim($_POST['deskripsi'] ?? '');
    $alamat       = trim($_POST['alamat'] ?? '');
    $latitude     = !empty($_POST['latitude']) ? (float)$_POST['latitude'] : null;
    $longitude    = !empty($_POST['longitude']) ? (float)$_POST['longitude'] : null;
    $status       = $_POST['status'] ?? 'aktif';
    
    // Validasi
    if (empty($nama_toko))    $errors[] = 'Nama toko wajib diisi.';
    if (empty($nama_pemilik)) $errors[] = 'Nama pemilik wajib diisi.';
    if (empty($nomor_wa))     $errors[] = 'Nomor WhatsApp wajib diisi.';
    if (!in_array($status, ['aktif', 'nonaktif'])) $status = 'aktif';
    
    // Upload foto profil
    $foto_profil = null;
    if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] === UPLOAD_ERR_OK) {
        $foto_profil = uploadDanCompressFoto($_FILES['foto_profil'], 'uploads/umkm');
        if ($foto_profil === false) {
            $errors[] = 'Gagal upload foto. Pastikan file berupa gambar (JPG/PNG/WebP) dan ukuran maks 5MB.';
            $foto_profil = null;
        }
    }
    
    // Simpan ke database
    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO umkm (nama_toko, nama_pemilik, nomor_wa, deskripsi, alamat, foto_profil, latitude, longitude, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$nama_toko, $nama_pemilik, $nomor_wa, $deskripsi, $alamat, $foto_profil, $latitude, $longitude, $status]);
        
        $_SESSION['flash_success'] = 'UMKM "' . $nama_toko . '" berhasil ditambahkan!';
        header('Location: /umkm-desa/admin/umkm/');
        exit;
    }
}

$pageTitle = 'Tambah UMKM';
$isAdmin   = true;

// Leaflet CSS & JS + Geocoder Plugin untuk map picker
$extraHead = '
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
';

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="admin-header">
    <h1 class="page-title">TAMBAH UMKM</h1>
    <nav class="breadcrumb">
        <a href="/umkm-desa/admin/umkm/">Kelola UMKM</a>
        <span class="breadcrumb-separator">›</span>
        <span>Tambah</span>
    </nav>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert--error">
        <ul style="margin:0; padding-left: 1rem;">
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="admin-form" id="form-tambah-umkm">
    <div class="row">
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="nama_toko" class="form-label">Nama UMKM *</label>
                <input type="text" id="nama_toko" name="nama_toko" class="form-input" 
                       value="<?= e($_POST['nama_toko'] ?? '') ?>" required>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="nama_pemilik" class="form-label">Nama Pemilik *</label>
                <input type="text" id="nama_pemilik" name="nama_pemilik" class="form-input" 
                       value="<?= e($_POST['nama_pemilik'] ?? '') ?>" required>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="nomor_wa" class="form-label">Nomor WhatsApp *</label>
                <input type="text" id="nomor_wa" name="nomor_wa" class="form-input" 
                       value="<?= e($_POST['nomor_wa'] ?? '') ?>" 
                       placeholder="08xxxxxxxxxx" required>
                <span class="form-hint">Format: 08xx, +62xx, atau 62xx</span>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="aktif" <?= ($_POST['status'] ?? 'aktif') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="nonaktif" <?= ($_POST['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="form-group">
        <label for="deskripsi" class="form-label">Deskripsi UMKM / Profil Usaha</label>
        <textarea id="deskripsi" name="deskripsi" class="form-textarea" rows="3" placeholder="Jelaskan bidang usaha, keunggulan produk/jasa, atau deskripsi ringkas UMKM ini..."><?= e($_POST['deskripsi'] ?? '') ?></textarea>
    </div>

    <div class="form-group">
        <label for="alamat" class="form-label">Alamat UMKM</label>
        <textarea id="alamat" name="alamat" class="form-textarea" rows="2"><?= e($_POST['alamat'] ?? '') ?></textarea>
    </div>
    
    <div class="form-group">
        <label for="foto_profil" class="form-label">Foto Profil / Banner UMKM</label>
        <input type="file" id="foto_profil" name="foto_profil" class="form-input form-file-input" 
               accept="image/jpeg,image/png,image/webp">
        <span class="form-hint">Format: JPG, PNG, atau WebP. Maks 5MB. Akan di-resize otomatis ke maks 800px.</span>
    </div>
    
    <!-- Map Picker -->
    <div class="form-group">
        <label class="form-label">Lokasi di Peta</label>
        <span class="form-hint">Klik atau geser marker untuk menandai lokasi UMKM</span>
        <div id="map-picker" class="map-container map-container-large"></div>
        <input type="hidden" id="latitude" name="latitude" value="<?= e($_POST['latitude'] ?? '') ?>">
        <input type="hidden" id="longitude" name="longitude" value="<?= e($_POST['longitude'] ?? '') ?>">
        <div style="margin-top: var(--space-xs);">
            <span class="form-hint">Koordinat: <span id="coord-display" data-mono>-6.526, 106.697</span></span>
        </div>
    </div>
    
    <div class="form-actions-bar">
        <button type="submit" class="btn btn--primary" id="btn-simpan-umkm">Simpan UMKM</button>
        <a href="/umkm-desa/admin/umkm/" class="btn btn--secondary">Batal</a>
    </div>
</form>

<script src="/umkm-desa/public/assets/js/map-picker.js"></script>
<script>
    initMapPicker('map-picker', 'latitude', 'longitude', 'coord-display');
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
