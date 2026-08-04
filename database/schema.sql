-- ============================================
-- SKEMA DATABASE — UMKM Desa Bantarsari
-- ============================================
-- Jalankan file ini di phpMyAdmin atau MySQL CLI
-- setelah membuat database 'umkm_bantarsari'
-- ============================================

CREATE DATABASE IF NOT EXISTS umkm_bantarsari
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE umkm_bantarsari;

-- Tabel Admin (single admin, login satu pintu)
CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel UMKM
CREATE TABLE IF NOT EXISTS umkm (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_toko VARCHAR(100) NOT NULL,
  nama_pemilik VARCHAR(100) NOT NULL,
  nomor_wa VARCHAR(20) NOT NULL,
  alamat TEXT,
  foto_profil VARCHAR(255),
  latitude DECIMAL(10,8),
  longitude DECIMAL(11,8),
  status ENUM('aktif','nonaktif') DEFAULT 'aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Produk/Jasa
CREATE TABLE IF NOT EXISTS produk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  umkm_id INT NOT NULL,
  kategori_item ENUM('produk','jasa') DEFAULT 'produk',
  nama_produk VARCHAR(150) NOT NULL,
  harga INT NOT NULL,
  harga_tampil VARCHAR(50) NULL,
  deskripsi TEXT,
  foto VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (umkm_id) REFERENCES umkm(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- SEED DATA ADMIN
-- ============================================
-- JANGAN jalankan INSERT ini langsung!
-- Jalankan file seed.php untuk generate hash password.
-- Atau, jika ingin manual, generate hash dulu:
--   php -r "echo password_hash('admin123', PASSWORD_DEFAULT);"
-- lalu paste hasilnya di query berikut:
-- INSERT INTO admins (username, password) VALUES ('admin', 'HASH_DARI_PHP');
