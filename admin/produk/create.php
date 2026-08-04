<?php
/**
 * Admin — Tambah Produk/Jasa
 */

require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

// Ambil daftar UMKM untuk dropdown
$umkmList = $pdo->query("SELECT id, nama_toko FROM umkm ORDER BY nama_toko ASC")->fetchAll();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $umkm_id       = (int)($_POST['umkm_id'] ?? 0);
    $kategori_item = $_POST['kategori_item'] ?? 'produk';
    $nama_produk   = trim($_POST['nama_produk'] ?? '');
    $harga         = (int)($_POST['harga'] ?? 0);
    $harga_tampil  = trim($_POST['harga_tampil'] ?? '') ?: null;
    $deskripsi     = trim($_POST['deskripsi'] ?? '');
    
    // Validasi
    if ($umkm_id <= 0) $errors[] = 'Pilih UMKM pemilik produk.';
    if (empty($nama_produk)) $errors[] = 'Nama produk/jasa wajib diisi.';
    if ($harga <= 0 && empty($harga_tampil)) $errors[] = 'Harga wajib diisi (angka atau teks tampilan).';
    if (!in_array($kategori_item, ['produk', 'jasa'])) $kategori_item = 'produk';
    
    // Upload foto
    $foto = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $foto = uploadDanCompressFoto($_FILES['foto'], 'uploads/produk');
        if ($foto === false) {
            $errors[] = 'Gagal upload foto. Pastikan file berupa gambar (JPG/PNG/WebP) dan ukuran maks 5MB.';
            $foto = null;
        }
    }
    
    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO produk (umkm_id, kategori_item, nama_produk, harga, harga_tampil, deskripsi, foto) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$umkm_id, $kategori_item, $nama_produk, $harga, $harga_tampil, $deskripsi, $foto]);
        
        $_SESSION['flash_success'] = 'Produk "' . $nama_produk . '" berhasil ditambahkan!';
        header('Location: /umkm-desa/admin/produk/');
        exit;
    }
}

$pageTitle = 'Tambah Produk/Jasa';
$isAdmin   = true;
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="admin-header">
    <h1 class="page-title">TAMBAH PRODUK / JASA</h1>
    <nav class="breadcrumb">
        <a href="/umkm-desa/admin/produk/">Kelola Produk</a>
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

<?php if (empty($umkmList)): ?>
    <div class="alert alert--error">
        Belum ada UMKM terdaftar. <a href="/umkm-desa/admin/umkm/create.php">Tambah UMKM dulu</a> sebelum menambah produk.
    </div>
<?php else: ?>

<form method="POST" enctype="multipart/form-data" class="admin-form" id="form-tambah-produk">
    <div class="row">
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="umkm_id" class="form-label">UMKM Pemilik *</label>
                <select id="umkm_id" name="umkm_id" class="form-select" required>
                    <option value="">— Pilih UMKM —</option>
                    <?php foreach ($umkmList as $u): ?>
                        <option value="<?= $u['id'] ?>" <?= ($_POST['umkm_id'] ?? '') == $u['id'] ? 'selected' : '' ?>>
                            <?= e($u['nama_toko']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="kategori_item" class="form-label">Kategori *</label>
                <select id="kategori_item" name="kategori_item" class="form-select">
                    <option value="produk" <?= ($_POST['kategori_item'] ?? 'produk') === 'produk' ? 'selected' : '' ?>>Produk</option>
                    <option value="jasa" <?= ($_POST['kategori_item'] ?? '') === 'jasa' ? 'selected' : '' ?>>Jasa</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="form-group">
        <label for="nama_produk" class="form-label">Nama Produk/Jasa *</label>
        <input type="text" id="nama_produk" name="nama_produk" class="form-input" 
               value="<?= e($_POST['nama_produk'] ?? '') ?>" required>
    </div>
    
    <div class="row">
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="harga" class="form-label">Harga (Rp) *</label>
                <input type="number" id="harga" name="harga" class="form-input" 
                       value="<?= e($_POST['harga'] ?? '') ?>" min="0" placeholder="50000">
                <span class="form-hint">Masukkan angka tanpa titik/koma</span>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="harga_tampil" class="form-label">Harga Tampilan (opsional)</label>
                <input type="text" id="harga_tampil" name="harga_tampil" class="form-input" 
                       value="<?= e($_POST['harga_tampil'] ?? '') ?>" placeholder="Mulai dari 50rb">
                <span class="form-hint">Teks bebas, ditampilkan ke pengunjung jika diisi (misal: "Mulai dari 50rb", "Nego")</span>
            </div>
        </div>
    </div>
    
    <div class="form-group">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" class="form-textarea" rows="4"><?= e($_POST['deskripsi'] ?? '') ?></textarea>
    </div>
    
    <div class="form-group">
        <label for="foto" class="form-label">Foto Produk/Jasa</label>
        <input type="file" id="foto" name="foto" class="form-input form-file-input" 
               accept="image/jpeg,image/png,image/webp">
        <span class="form-hint">Format: JPG, PNG, atau WebP. Maks 5MB.</span>
    </div>
    
    <div class="form-actions-bar">
        <button type="submit" class="btn btn--primary" id="btn-simpan-produk">Simpan Produk</button>
        <a href="/umkm-desa/admin/produk/" class="btn btn--secondary">Batal</a>
    </div>
</form>

<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
