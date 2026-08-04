<?php
/**
 * Login Admin — UMKM Desa Bantarsari
 */

session_start();

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: /umkm-desa/admin/dashboard.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$error = '';

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        
        if ($admin && password_verify($password, $admin['password'])) {
            // Login berhasil
            $_SESSION['admin_id']       = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['last_activity']  = time();
            
            header('Location: /umkm-desa/admin/dashboard.php');
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}

// Ambil flash message jika ada (mis. dari session timeout)
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);
if ($flashError && empty($error)) {
    $error = $flashError;
}

$assetBase = '/umkm-desa/public/assets';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — UMKM Desa Bantarsari</title>
    <link rel="icon" type="image/png" href="<?= $assetBase ?>/images/favicon.png?v=3">
    <link rel="shortcut icon" type="image/png" href="<?= $assetBase ?>/images/favicon.png?v=3">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@700;800;900&family=IBM+Plex+Mono:wght@400&family=Literata:opsz,wght@7..72,400;7..72,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $assetBase ?>/css/style.css">
</head>
<body class="login-body">

<div class="login-wrapper">
    <div class="login-card">
        <!-- Logo -->
        <div class="login-logo">
            <img src="<?= $assetBase ?>/images/logodesa.png?v=3" alt="Logo Desa Bantarsari">
        </div>
        
        <h1 class="login-title">LOGIN ADMIN</h1>
        <p class="login-subtitle">UMKM Desa Bantarsari</p>
        
        <?php if ($error): ?>
            <div class="alert alert--error" role="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="POST" action="" class="login-form" autocomplete="off">
            <div class="form-group">
                <label for="username" class="form-label">Username</label>
                <input type="text" 
                       id="username" 
                       name="username" 
                       class="form-input" 
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                       required
                       autofocus>
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       class="form-input" 
                       required>
            </div>
            
            <button type="submit" class="btn btn--primary btn--full" id="btn-login">Masuk</button>
        </form>
        
        <p class="login-footer-text">
            <a href="/umkm-desa/public/">← Kembali ke halaman utama</a>
        </p>
    </div>
</div>

</body>
</html>
