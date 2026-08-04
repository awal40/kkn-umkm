<?php
/**
 * Admin — Edit UMKM
 */

require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

// Ambil data UMKM
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM umkm WHERE id = ?");
$stmt->execute([$id]);
$umkm = $stmt->fetch();

if (!$umkm) {
    $_SESSION['flash_error'] = 'UMKM tidak ditemukan.';
    header('Location: /umkm-desa/admin/umkm/');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_toko    = trim($_POST['nama_toko'] ?? '');
    $nama_pemilik = trim($_POST['nama_pemilik'] ?? '');
    $nomor_wa     = trim($_POST['nomor_wa'] ?? '');
    $deskripsi    = trim($_POST['deskripsi'] ?? '');
    $alamat       = trim($_POST['alamat'] ?? '');
    $latitude     = !empty($_POST['latitude']) ? (float)$_POST['latitude'] : null;
    $longitude    = !empty($_POST['longitude']) ? (float)$_POST['longitude'] : null;
    $status       = $_POST['status'] ?? 'aktif';
    
    if (empty($nama_toko))    $errors[] = 'Nama toko wajib diisi.';
    if (empty($nama_pemilik)) $errors[] = 'Nama pemilik wajib diisi.';
    if (empty($nomor_wa))     $errors[] = 'Nomor WhatsApp wajib diisi.';
    if (!in_array($status, ['aktif', 'nonaktif'])) $status = 'aktif';
    
    // Upload foto baru (jika ada)
    $foto_profil = $umkm['foto_profil']; // default: foto lama
    if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] === UPLOAD_ERR_OK) {
        $fotoNew = uploadDanCompressFoto($_FILES['foto_profil'], 'uploads/umkm');
        if ($fotoNew === false) {
            $errors[] = 'Gagal upload foto. Pastikan file berupa gambar (JPG/PNG/WebP) dan ukuran maks 5MB.';
        } else {
            // Hapus foto lama
            hapusFotoLama('uploads/umkm', $umkm['foto_profil']);
            $foto_profil = $fotoNew;
        }
    }
    
    if (empty($errors)) {
        $stmt = $pdo->prepare("
            UPDATE umkm SET nama_toko=?, nama_pemilik=?, nomor_wa=?, deskripsi=?, alamat=?, foto_profil=?, latitude=?, longitude=?, status=?
            WHERE id=?
        ");
        $stmt->execute([$nama_toko, $nama_pemilik, $nomor_wa, $deskripsi, $alamat, $foto_profil, $latitude, $longitude, $status, $id]);
        
        $_SESSION['flash_success'] = 'UMKM "' . $nama_toko . '" berhasil diperbarui!';
        header('Location: /umkm-desa/admin/umkm/');
        exit;
    }
    
    // Jika ada error, update $umkm untuk re-fill form
    $umkm['nama_toko']    = $nama_toko;
    $umkm['nama_pemilik'] = $nama_pemilik;
    $umkm['nomor_wa']     = $nomor_wa;
    $umkm['deskripsi']    = $deskripsi;
    $umkm['alamat']       = $alamat;
    $umkm['latitude']     = $latitude;
    $umkm['longitude']    = $longitude;
    $umkm['status']       = $status;
    $umkm['foto_profil']  = $foto_profil;
}

$pageTitle = 'Edit UMKM';
$isAdmin   = true;

$extraHead = '
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
';

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="admin-header">
    <h1 class="page-title">EDIT UMKM</h1>
    <nav class="breadcrumb">
        <a href="/umkm-desa/admin/umkm/">Kelola UMKM</a>
        <span class="breadcrumb-separator">›</span>
        <span><?= e($umkm['nama_toko']) ?></span>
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

<form method="POST" enctype="multipart/form-data" class="admin-form" id="form-edit-umkm">
    <div class="row">
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="nama_toko" class="form-label">Nama UMKM *</label>
                <input type="text" id="nama_toko" name="nama_toko" class="form-input" 
                       value="<?= e($umkm['nama_toko']) ?>" required>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="nama_pemilik" class="form-label">Nama Pemilik *</label>
                <input type="text" id="nama_pemilik" name="nama_pemilik" class="form-input" 
                       value="<?= e($umkm['nama_pemilik']) ?>" required>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="nomor_wa" class="form-label">Nomor WhatsApp *</label>
                <input type="text" id="nomor_wa" name="nomor_wa" class="form-input" 
                       value="<?= e($umkm['nomor_wa']) ?>" placeholder="08xxxxxxxxxx" required>
                <span class="form-hint">Format: 08xx, +62xx, atau 62xx</span>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="aktif" <?= $umkm['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="nonaktif" <?= $umkm['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="form-group">
        <label for="deskripsi" class="form-label">Deskripsi UMKM / Profil Usaha</label>
        <textarea id="deskripsi" name="deskripsi" class="form-textarea" rows="3" placeholder="Jelaskan bidang usaha, keunggulan produk/jasa, atau deskripsi ringkas UMKM ini..."><?= e($umkm['deskripsi'] ?? '') ?></textarea>
    </div>

    <div class="form-group">
        <label for="alamat" class="form-label">Alamat UMKM</label>
        <textarea id="alamat" name="alamat" class="form-textarea" rows="2"><?= e($umkm['alamat']) ?></textarea>
    </div>
    
    <div class="form-group">
        <label for="foto_profil" class="form-label">Foto Profil / Banner UMKM</label>
        <?php if ($umkm['foto_profil']): ?>
            <div style="margin-bottom: var(--space-sm);">
                <img src="/umkm-desa/uploads/umkm/<?= e($umkm['foto_profil']) ?>" alt="Foto saat ini" class="form-preview-image">
                <span class="form-hint">Foto saat ini. Upload baru untuk mengganti.</span>
            </div>
        <?php endif; ?>
        <input type="file" id="foto_profil" name="foto_profil" class="form-input form-file-input" 
               accept="image/jpeg,image/png,image/webp">
        <span class="form-hint">Format: JPG, PNG, atau WebP. Maks 5MB.</span>
    </div>
    
    <!-- Map Picker -->
    <div class="form-group">
        <label class="form-label">Lokasi di Peta</label>
        <span class="form-hint">Klik atau geser marker untuk memperbarui lokasi UMKM</span>
        <div id="map-picker" class="map-container map-container-large"></div>
        <input type="hidden" id="latitude" name="latitude" value="<?= e($umkm['latitude'] ?? '') ?>">
        <input type="hidden" id="longitude" name="longitude" value="<?= e($umkm['longitude'] ?? '') ?>">
        <div style="margin-top: var(--space-xs);">
            <span class="form-hint">Koordinat: <span id="coord-display" data-mono><?= e(($umkm['latitude'] ?? '-6.526') . ', ' . ($umkm['longitude'] ?? '106.697')) ?></span></span>
        </div>
    </div>
    
    <div class="form-actions-bar">
        <button type="submit" class="btn btn--primary" id="btn-simpan-umkm">Perbarui UMKM</button>
        <a href="/umkm-desa/admin/umkm/" class="btn btn--secondary">Batal</a>
    </div>
</form>

<script src="/umkm-desa/public/assets/js/map-picker.js"></script>
<script>
    initMapPicker('map-picker', 'latitude', 'longitude', 'coord-display',
        <?= $umkm['latitude'] ? $umkm['latitude'] : '-6.526' ?>,
        <?= $umkm['longitude'] ? $umkm['longitude'] : '106.697' ?>
    );
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
