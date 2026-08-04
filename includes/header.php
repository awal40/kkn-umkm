<?php
/**
 * Header — UMKM Desa Bantarsari
 * 
 * Include di semua halaman. Variabel yang bisa di-set sebelum include:
 * - $pageTitle (string)  — judul halaman untuk <title>
 * - $isAdmin  (bool)     — true jika halaman admin (menampilkan nav admin)
 * - $extraHead (string)  — CSS/JS tambahan di <head>
 */

if (!isset($pageTitle)) $pageTitle = 'UMKM Desa Bantarsari';
if (!isset($isAdmin))   $isAdmin = false;
if (!isset($extraHead)) $extraHead = '';

// Start session jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Base path untuk aset
$assetBase = '/umkm-desa/public/assets';
$logoPath  = $assetBase . '/images/logodesa.png?v=3';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Katalog UMKM Desa Bantarsari, Kecamatan Rancabungur, Kabupaten Bogor. Temukan produk dan jasa lokal dari warga desa.">
    <title><?= htmlspecialchars($pageTitle) ?> — UMKM Desa Bantarsari</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= $assetBase ?>/images/favicon.png?v=3">
    <link rel="shortcut icon" type="image/png" href="<?= $assetBase ?>/images/favicon.png?v=3">
    <link rel="apple-touch-icon" href="<?= $assetBase ?>/images/favicon.png?v=3">
    
    <!-- Google Fonts: Plus Jakarta Sans, Outfit, IBM Plex Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@600;700;800&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 (grid & utility only) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= $assetBase ?>/css/style.css">
    
    <?= $extraHead ?>
</head>
<body class="<?= $isAdmin ? 'admin-body' : 'public-body' ?>">

<!-- ===== MODERN GLASSMORPHISM NAVBAR ===== -->
<header class="navbar-umkm" id="navbar-main">
    <div class="container">
        <div class="navbar-inner">
            <!-- Logo & Brand -->
            <a href="/umkm-desa/public/" class="navbar-brand">
                <div class="navbar-logo-wrapper">
                    <img src="<?= $logoPath ?>" alt="Logo Desa Bantarsari" class="navbar-logo">
                </div>
                <div class="navbar-brand-text">
                    <span class="navbar-title">UMKM DESA BANTARSARI</span>
                    <span class="navbar-subtitle">Kec. Rancabungur · Kab. Bogor</span>
                </div>
            </a>
            
            <!-- Hamburger Menu (Mobile) -->
            <button class="navbar-toggle" id="navbar-toggle" aria-label="Toggle navigasi" aria-expanded="false">
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
            </button>
            
            <!-- Navigation Links -->
            <nav class="navbar-menu" id="navbar-menu">
                <?php if ($isAdmin): ?>
                    <a href="/umkm-desa/admin/dashboard.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'dashboard.php') !== false ? 'active' : '' ?>">Dashboard</a>
                    <a href="/umkm-desa/admin/umkm/" class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/admin/umkm/') !== false ? 'active' : '' ?>">Kelola UMKM</a>
                    <a href="/umkm-desa/admin/produk/" class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/admin/produk/') !== false ? 'active' : '' ?>">Kelola Produk</a>
                    <a href="/umkm-desa/public/" class="nav-link nav-btn-outline" target="_blank">Lihat Situs</a>
                    <a href="/umkm-desa/admin/logout.php" class="nav-link nav-link--logout">Logout</a>
                <?php else: ?>
                    <a href="/umkm-desa/public/" class="nav-link <?= $_SERVER['REQUEST_URI'] === '/umkm-desa/public/' || strpos($_SERVER['PHP_SELF'], 'index.php') !== false ? 'active' : '' ?>">Beranda</a>
                    <a href="/umkm-desa/public/?kategori=produk" class="nav-link">Produk</a>
                    <a href="/umkm-desa/public/?kategori=jasa" class="nav-link">Jasa</a>
                    <?php if (isset($_SESSION['admin_id'])): ?>
                        <a href="/umkm-desa/admin/dashboard.php" class="nav-link nav-btn-cta">Admin Panel</a>
                    <?php else: ?>
                        <a href="/umkm-desa/admin/login.php" class="nav-link nav-btn-cta">Admin Login</a>
                    <?php endif; ?>
                <?php endif; ?>
            </nav>
        </div>
    </div>
</header>


<!-- ===== MAIN CONTENT ===== -->
<main class="main-content">
    <div class="container">
        <?php
        // Flash messages
        if (session_status() === PHP_SESSION_NONE) session_start();
        $flashSuccess = $_SESSION['flash_success'] ?? null;
        $flashError   = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);
        
        if ($flashSuccess): ?>
            <div class="alert alert--success" role="alert"><?= htmlspecialchars($flashSuccess) ?></div>
        <?php endif; ?>
        
        <?php if ($flashError): ?>
            <div class="alert alert--error" role="alert"><?= htmlspecialchars($flashError) ?></div>
        <?php endif; ?>
