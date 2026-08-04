<?php
/**
 * Konfigurasi Database — UMKM Desa Bantarsari
 * 
 * Ganti nilai constant di bawah sesuai environment:
 * - Lokal (XAMPP/Laragon): biasanya host=localhost, user=root, pass kosong
 * - InfinityFree: lihat panel cPanel untuk host, user, pass, dbname
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'umkm_bantarsari');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Jangan tampilkan detail error ke publik di production
    die('Koneksi database gagal. Hubungi administrator.');
}
