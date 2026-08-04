<?php
/**
 * Logout Admin — UMKM Desa Bantarsari
 */

session_start();
session_unset();
session_destroy();

header('Location: /umkm-desa/admin/login.php');
exit;
