<?php
/**
 * Auth Guard — UMKM Desa Bantarsari
 * 
 * Include file ini di setiap halaman admin untuk memastikan
 * hanya admin yang sudah login yang bisa mengakses.
 */

session_start();

// Session timeout: 30 menit
define('SESSION_TIMEOUT', 1800);

/**
 * Cek apakah admin sudah login. 
 * Jika belum, redirect ke halaman login.
 */
function requireLogin() {
    // Cek apakah session admin ada
    if (!isset($_SESSION['admin_id'])) {
        header('Location: /umkm-desa/admin/login.php');
        exit;
    }
    
    // Cek session timeout
    if (isset($_SESSION['last_activity'])) {
        $idle = time() - $_SESSION['last_activity'];
        if ($idle > SESSION_TIMEOUT) {
            // Session expired
            session_unset();
            session_destroy();
            session_start();
            $_SESSION['flash_error'] = 'Sesi Anda telah berakhir. Silakan login kembali.';
            header('Location: /umkm-desa/admin/login.php');
            exit;
        }
    }
    
    // Update waktu aktivitas terakhir
    $_SESSION['last_activity'] = time();
}

/**
 * Cek apakah admin sedang login (tanpa redirect).
 * Berguna untuk menampilkan elemen kondisional.
 */
function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}
