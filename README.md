# UMKM Desa Bantarsari

Aplikasi katalog UMKM Desa Bantarsari, Kecamatan Rancabungur, Kabupaten Bogor, Jawa Barat.

Aplikasi ini menampilkan daftar UMKM (Usaha Mikro Kecil Menengah) beserta produk dan jasa yang ditawarkan. Pengunjung dapat melihat katalog, mencari produk, dan menghubungi penjual langsung via WhatsApp.

---

## Fitur Utama

- **Katalog UMKM** — Daftar toko/usaha warga desa dengan foto dan informasi lengkap
- **Detail UMKM** — Profil toko, alamat, peta lokasi (OpenStreetMap)
- **Produk & Jasa** — Daftar dagangan tiap UMKM dengan foto, harga, dan deskripsi
- **Tombol WhatsApp** — Langsung hubungi penjual dengan pesan otomatis
- **Panel Admin** — Kelola data UMKM dan produk (login admin only)
- **Upload Foto Otomatis** — Foto di-resize dan dikompres otomatis saat upload

---

## Cara Install Lokal (XAMPP / Laragon)

### 1. Siapkan Server Lokal
- Download dan install [XAMPP](https://www.apachefriends.org/) atau [Laragon](https://laragon.org/)
- Pastikan Apache dan MySQL sudah berjalan

### 2. Copy File Proyek
- Copy folder `umkm-desa/` ke dalam folder `htdocs/` (XAMPP) atau `www/` (Laragon)
- Hasilnya: `C:\xampp\htdocs\umkm-desa\` (Windows)

### 3. Buat Database
- Buka **phpMyAdmin** di browser: `http://localhost/phpmyadmin`
- Klik **New** → buat database baru dengan nama: `umkm_bantarsari`
- Klik database `umkm_bantarsari` → tab **Import** → pilih file `database/schema.sql` → klik **Go**

### 4. Sesuaikan Konfigurasi Database
- Buka file `config/database.php`
- Pastikan pengaturan sudah sesuai (biasanya default XAMPP sudah benar):
  ```php
  define('DB_HOST', 'localhost');
  define('DB_NAME', 'umkm_bantarsari');
  define('DB_USER', 'root');
  define('DB_PASS', '');  // kosong untuk XAMPP default
  ```

### 5. Buat Akun Admin
- Buka browser: `http://localhost/umkm-desa/database/seed.php`
- Atau jalankan dari terminal: `php database/seed.php`
- **PENTING:** Hapus file `database/seed.php` setelah selesai!

### 6. Akses Aplikasi
- Halaman publik: `http://localhost/umkm-desa/public/`
- Login admin: `http://localhost/umkm-desa/admin/login.php`
  - Username: `admin`
  - Password: `admin123`

---

## Cara Deploy ke InfinityFree

### 1. Buat Akun InfinityFree
- Daftar di [infinityfree.com](https://www.infinityfree.com/)
- Buat hosting baru (free plan)

### 2. Upload File
- Buka **File Manager** atau gunakan **FTP client** (FileZilla)
- Upload semua isi folder `umkm-desa/` ke folder `htdocs/umkm-desa/` di hosting

### 3. Buat Database MySQL
- Masuk ke **cPanel** InfinityFree
- Buka **MySQL Databases** → buat database baru
- Catat: nama database, username, password, dan hostname (biasanya `sqlXXX.infinityfree.com`)

### 4. Import Schema
- Buka **phpMyAdmin** dari cPanel
- Pilih database yang baru dibuat → tab **Import** → upload file `database/schema.sql`

### 5. Sesuaikan Config
- Edit file `config/database.php` dengan data dari langkah 3:
  ```php
  define('DB_HOST', 'sqlXXX.infinityfree.com');  // ganti sesuai hosting
  define('DB_NAME', 'ifXXXX_umkm_bantarsari');   // ganti sesuai hosting
  define('DB_USER', 'ifXXXX_admin');              // ganti sesuai hosting
  define('DB_PASS', 'password_anda');             // ganti sesuai hosting
  ```

### 6. Seed Admin & Akses
- Buka `https://domain-anda.infinityfreeapp.com/umkm-desa/database/seed.php`
- Hapus file `seed.php` setelah selesai
- Akses aplikasi di `https://domain-anda.infinityfreeapp.com/umkm-desa/public/`

---

## Cara Ganti Password Admin

1. Login ke admin panel
2. Jalankan query berikut di phpMyAdmin:
   ```sql
   UPDATE admins SET password = '$2y$...' WHERE username = 'admin';
   ```
   Untuk generate hash password baru, jalankan di terminal:
   ```
   php -r "echo password_hash('password_baru_anda', PASSWORD_DEFAULT);"
   ```
   Atau buat file PHP sederhana:
   ```php
   <?php echo password_hash('password_baru_anda', PASSWORD_DEFAULT); ?>
   ```

---

## Cara Menambah UMKM & Produk (Untuk Admin Desa)

### Menambah UMKM Baru
1. Login ke admin panel
2. Klik **Kelola UMKM** → **+ Tambah UMKM**
3. Isi data toko:
   - **Nama Toko** — nama usaha/toko
   - **Nama Pemilik** — nama pemilik usaha
   - **Nomor WhatsApp** — nomor HP penjual (format 08xxx)
   - **Alamat** — alamat lengkap toko
   - **Foto** — foto toko/banner (opsional, akan di-resize otomatis)
   - **Lokasi di Peta** — klik/geser marker ke lokasi toko yang benar
4. Klik **Simpan UMKM**

### Menambah Produk/Jasa
1. Pastikan UMKM sudah ditambahkan terlebih dahulu
2. Klik **Kelola Produk** → **+ Tambah Produk/Jasa**
3. Isi data:
   - **UMKM Pemilik** — pilih toko pemilik produk
   - **Kategori** — produk (barang) atau jasa (layanan)
   - **Nama Produk** — nama dagangan
   - **Harga** — harga dalam angka (Rp)
   - **Harga Tampilan** — opsional, teks bebas (misal "Mulai dari 50rb", "Nego")
   - **Deskripsi** — penjelasan produk
   - **Foto** — foto produk (opsional)
4. Klik **Simpan Produk**

---

## Integrasi dengan OpenSID

Aplikasi ini berdiri sendiri (self-contained) dan **tidak** terhubung ke database OpenSID. Untuk menampilkan link ke aplikasi ini dari website OpenSID desa:

1. Login ke admin OpenSID Desa Bantarsari
2. Masuk ke menu **Pengaturan** → **Web** → **Menu/Navigasi**
3. Tambahkan menu baru:
   - Nama: **UMKM Desa**
   - URL: `https://[domain-hosting]/umkm-desa/public/`
   - Target: Buka di tab baru
4. Simpan

---

## Catatan Penting

### Risiko InfinityFree
- Akun hosting gratis InfinityFree bisa di-**suspend sementara** jika tidak ada aktivitas dalam waktu lama
- Untuk reaktivasi: login ke dashboard InfinityFree → klik tombol reaktivasi
- Disarankan untuk login dan cek akun minimal 1x sebulan

### Keamanan
- Ganti password admin default (`admin123`) segera setelah deploy!
- Jangan lupa hapus file `database/seed.php` setelah seeding
- File `config/database.php` berisi credential database — jangan share ke publik
- Jika menggunakan Git, tambahkan `config/database.php` ke `.gitignore`

### Teknis
- PHP minimum: 7.4 (disarankan 8.0+)
- Database: MySQL 5.7+ atau MariaDB 10.3+
- Perlu: ekstensi PHP GD (untuk resize foto)
- Kuota disk InfinityFree terbatas — foto otomatis dikompres saat upload untuk menghemat ruang

---

## Stack Teknologi

- PHP native (PDO)
- MySQL / MariaDB
- HTML5, CSS3, JavaScript vanilla
- Bootstrap 5 (grid system only)
- Leaflet.js + OpenStreetMap (peta lokasi)
- Google Fonts (Big Shoulders Display, Literata, IBM Plex Mono)

---

*Dikembangkan dalam program KKN — Desa Bantarsari, Kec. Rancabungur, Kab. Bogor, Jawa Barat*
