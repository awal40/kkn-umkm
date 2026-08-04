<?php
/**
 * Helper Functions — UMKM Desa Bantarsari
 */

/**
 * Sanitize output untuk HTML (mencegah XSS)
 */
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Format nomor WhatsApp ke format internasional (62xxx)
 * Menangani input: 08xx, +628xx, 628xx, dengan spasi/strip
 */
function formatNomorWA($nomor) {
    // Buang semua karakter non-digit
    $nomor = preg_replace('/\D/', '', $nomor);
    // Jika diawali 0, ganti dengan 62
    if (substr($nomor, 0, 1) === '0') {
        $nomor = '62' . substr($nomor, 1);
    }
    return $nomor;
}

/**
 * Generate link WhatsApp dengan pesan otomatis
 */
function linkWhatsApp($nomor_wa, $nama_produk) {
    $nomor = formatNomorWA($nomor_wa);
    $teks  = "Halo, saya melihat produk {$nama_produk} di UMKM Desa Bantarsari. Apakah stoknya masih ada?";
    return "https://wa.me/{$nomor}?text=" . urlencode($teks);
}

/**
 * Format harga ke Rupiah
 */
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

/**
 * Hitung dimensi baru setelah resize dengan menjaga aspect ratio.
 * Fungsi murni (tanpa I/O) — bisa di-unit-test langsung.
 *
 * @param int $lebarAsli  — lebar asli gambar
 * @param int $tinggiAsli — tinggi asli gambar
 * @param int $maxWidth   — lebar maksimal yang diinginkan
 * @return array ['width' => int, 'height' => int]
 */
function hitungDimensiResize($lebarAsli, $tinggiAsli, $maxWidth) {
    if ($lebarAsli <= $maxWidth) {
        return ['width' => $lebarAsli, 'height' => $tinggiAsli];
    }
    $ratio = $maxWidth / $lebarAsli;
    return [
        'width'  => $maxWidth,
        'height' => (int) round($tinggiAsli * $ratio)
    ];
}

/**
 * Upload dan compress foto
 * @param array  $file          — $_FILES['field_name']
 * @param string $folderTujuan  — path folder tujuan (mis. 'uploads/umkm/')
 * @param int    $maxWidth      — lebar maksimal dalam pixel
 * @param int    $quality       — kualitas JPEG (0-100)
 * @return string|false         — nama file tersimpan, atau false jika gagal
 */
function uploadDanCompressFoto($file, $folderTujuan, $maxWidth = 800, $quality = 80) {
    // Validasi error upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    // Validasi ukuran file (maks 5MB)
    $maxSize = 5 * 1024 * 1024; // 5MB
    if ($file['size'] > $maxSize) {
        return false;
    }
    
    // Validasi MIME type asli via finfo (bukan cuma ekstensi)
    $finfo    = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    $allowed  = ['image/jpeg', 'image/png', 'image/webp'];
    
    if (!in_array($mimeType, $allowed)) {
        return false;
    }
    
    // Buat folder jika belum ada
    $basePath = __DIR__ . '/../' . rtrim($folderTujuan, '/') . '/';
    if (!is_dir($basePath)) {
        mkdir($basePath, 0755, true);
    }
    
    // Load gambar berdasarkan MIME type
    switch ($mimeType) {
        case 'image/jpeg':
            $sourceImage = imagecreatefromjpeg($file['tmp_name']);
            break;
        case 'image/png':
            $sourceImage = imagecreatefrompng($file['tmp_name']);
            break;
        case 'image/webp':
            $sourceImage = imagecreatefromwebp($file['tmp_name']);
            break;
        default:
            return false;
    }
    
    if (!$sourceImage) {
        return false;
    }
    
    // Dapatkan dimensi asli
    $origWidth  = imagesx($sourceImage);
    $origHeight = imagesy($sourceImage);
    
    // Resize jika melebihi max width (jaga aspect ratio)
    $dimensiBaru = hitungDimensiResize($origWidth, $origHeight, $maxWidth);
    if ($dimensiBaru['width'] !== $origWidth || $dimensiBaru['height'] !== $origHeight) {
        $newWidth  = $dimensiBaru['width'];
        $newHeight = $dimensiBaru['height'];
        
        $resized = imagecreatetruecolor($newWidth, $newHeight);
        // Preserve transparency for PNG
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        
        imagecopyresampled($resized, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);
        imagedestroy($sourceImage);
        $sourceImage = $resized;
    }
    
    // Generate nama file unik
    $namaFile = uniqid('img_', true) . '.jpg';
    $fullPath = $basePath . $namaFile;
    
    // Simpan sebagai JPEG
    $success = imagejpeg($sourceImage, $fullPath, $quality);
    imagedestroy($sourceImage);
    
    if ($success) {
        return $namaFile;
    }
    
    return false;
}

/**
 * Hapus file foto lama dari server
 */
function hapusFotoLama($folderTujuan, $namaFile) {
    if (empty($namaFile)) return;
    
    $fullPath = __DIR__ . '/../' . rtrim($folderTujuan, '/') . '/' . $namaFile;
    if (file_exists($fullPath)) {
        unlink($fullPath);
    }
}

/**
 * Dapatkan base URL aplikasi
 */
function baseUrl($path = '') {
    $base = '/umkm-desa';
    return $base . '/' . ltrim($path, '/');
}

/**
 * Flash message helpers
 */
function setFlash($type, $message) {
    $_SESSION['flash_' . $type] = $message;
}

function getFlash($type) {
    $key = 'flash_' . $type;
    if (isset($_SESSION[$key])) {
        $msg = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $msg;
    }
    return null;
}

/**
 * Redirect helper
 */
function redirect($url) {
    header("Location: $url");
    exit;
}
