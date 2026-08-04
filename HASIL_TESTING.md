# LAPORAN HASIL AUTOMATED TESTING — UMKM DESA BANTARSARI

**Tanggal Pengujian:** 3 Agustus 2026  
**Environment:** Lokal (XAMPP v8.2.12 - Windows)  
**Tujuan:** Automated Testing (Unit Testing + E2E Testing) sebelum Deploy ke Hosting InfinityFree  
**Status Akhir:** ✅ **100% PASSED (28 / 28 Test Lulus)**

---

## 📊 Ringkasan Eksekutif

| Kategori Pengujian | Framework / Tool | Jumlah Test | Lulus | Gagal | Durasi Eksekusi |
|---|---|:---:|:---:|:---:|:---:|
| **Unit Testing** | PHPUnit 11.5.56 | **11 Test** (14 Assertions) | 11 | 0 | 0.32 Detik |
| **E2E Testing** | Playwright (Chromium) | **17 Skenario** | 17 | 0 | 1.4 Menit |
| **TOTAL** | | **28 Test** | **28** | **0** | **~1.5 Menit** |

---

## 1. Unit Testing — PHPUnit (11 Test)

Pengujian unit dijalankan menggunakan PHPUnit 11.5 untuk menguji fungsi-fungsi pustaka pada [`includes/functions.php`](file:///c:/xampp/htdocs/umkm-desa/includes/functions.php).

### 1.1 `FormatNomorWATest.php` (6 Skenario Test)
Menguji pengubahan format input nomor WhatsApp menjadi format internasional `628xxx`:

| # | Kasus Test | Input | Expected Output | Status |
|---|---|---|---|:---:|
| 1 | Awalan 0 | `"081234567890"` | `"6281234567890"` | ✅ LULUS |
| 2 | Format +62 | `"+6281234567890"` | `"6281234567890"` | ✅ LULUS |
| 3 | Sudah 62 | `"6281234567890"` | `"6281234567890"` | ✅ LULUS |
| 4 | Karakter Strip | `"0812-3456-7890"` | `"6281234567890"` | ✅ LULUS |
| 5 | Karakter Spasi | `"0812 3456 7890"` | `"6281234567890"` | ✅ LULUS |
| 6 | Input Kosong | `""` | `""` *(Return string kosong, tidak crash 500)* | ✅ LULUS |

### 1.2 `HitungDimensiResizeTest.php` (3 Skenario Test)
Menguji fungsi murni `hitungDimensiResize()` untuk kalkulasi proporsi aspek gambar saat dikompresi:

| # | Kasus Test | Dimensi Asli | Max Width | Expected Output | Status |
|---|---|---|---|---|:---:|
| 1 | Portrait Besar | `3000×4000` px | `800` px | `800×1067` px *(aspect ratio terjaga)* | ✅ LULUS |
| 2 | Di Bawah Max Width | `600×400` px | `800` px | `600×400` px *(tidak di-resize)* | ✅ LULUS |
| 3 | Landscape Besar | `4000×2000` px | `800` px | `800×400` px *(aspect ratio terjaga)* | ✅ LULUS |

### 1.3 `ValidasiMimeTest.php` (2 Skenario Test)
Menguji validasi keamanan tipe MIME asli file upload menggunakan PHP `finfo`:

| # | Kasus Test | Input File | Respon Sistem | Status |
|---|---|---|---|:---:|
| 1 | PHP tersamar `.jpg` | File `script.php` di-rename `malicious.jpg` | **DITOLAK** *(finfo membaca MIME text/x-php)* | ✅ LULUS |
| 2 | Gambar JPEG valid | File JPEG 100x100 asli | **DITERIMA** *(mengembalikan nama file tersimpan)* | ✅ LULUS |

---

## 2. E2E Testing — Playwright (17 Skenario)

Pengujian End-to-End (E2E) simulasi pengguna & admin pada browser Chromium headless via Playwright:

### 2.1 Alur Publik (7 Skenario) — [`tests/e2e/public-flow.spec.js`](file:///c:/xampp/htdocs/umkm-desa/tests/e2e/public-flow.spec.js)

| # | Skenario Pengujian | Assertion & Verifikasi | Status |
|---|---|---|:---:|
| 1 | Buka Halaman Katalog Utama | Minimal 1 kartu UMKM tampil di halaman | ✅ LULUS |
| 2 | Klik Kartu UMKM | Redirect ke halaman detail UMKM (`umkm-detail.php?id=x`) | ✅ LULUS |
| 3 | Klik Detail Produk | Redirect ke detail produk (`produk-detail.php?id=x`), foto & harga tampil | ✅ LULUS |
| 4 | Cek Link WhatsApp | Attribute `href` mengandung `wa.me/62...` dan `text=` ter-encode benar | ✅ LULUS |
| 5 | Pencarian Produk via Search Bar | Hasil sesuai keyword / tampil pesan tidak ada hasil yang jelas (bukan error 500) | ✅ LULUS |
| 6 | Responsive Viewport Mobile (375px) | Layout 1 kolom, tidak ada horizontal overflow (`scrollWidth` ≤ 375px) | ✅ LULUS |
| 7 | Detail Produk Mobile (375px) | Tombol WA Floating Sticky muncul melayang di bawah layar | ✅ LULUS |

### 2.2 Alur Admin (8 Skenario) — [`tests/e2e/admin-flow.spec.js`](file:///c:/xampp/htdocs/umkm-desa/tests/e2e/admin-flow.spec.js)

| # | Skenario Pengujian | Assertion & Verifikasi | Status |
|---|---|---|:---:|
| 8 | Login Kredensial Salah | Pesan error *"Username atau password salah"* muncul, tetap di login | ✅ LULUS |
| 9 | Login Kredensial Benar (`admin` / `admin123`) | Redirect ke dashboard admin (`admin/dashboard.php`) | ✅ LULUS |
| 10 | Akses Dashboard Tanpa Login | Auth Guard memblokir & redirect otomatis ke `admin/login.php` | ✅ LULUS |
| 11 | Tambah UMKM Baru (dengan Map Picker) | Data tersimpan, koordinat peta terisi, tampil di list UMKM | ✅ LULUS |
| 12 | Tambah Produk Baru + Upload Foto (>2MB) | Produk tersimpan, file foto terkompresi otomatis | ✅ LULUS |
| 13 | Edit Produk + Ganti Foto | Produk terbarui, file foto lama di server terhapus (*no orphan file*) | ✅ LULUS |
| 14 | Hapus UMKM (Cascade Delete) | UMKM & seluruh produk terkait terhapus dari database | ✅ LULUS |
| 15 | Logout Admin | Session dihancurkan, akses kembali ke dashboard ter-redirect ke login | ✅ LULUS |

### 2.3 Keamanan Dasar (2 Skenario) — [`tests/e2e/security.spec.js`](file:///c:/xampp/htdocs/umkm-desa/tests/e2e/security.spec.js)

| # | Skenario Pengujian | Assertion & Verifikasi | Status |
|---|---|---|:---:|
| 16 | Upload File `.php` Disamarkan `.jpg` | Ditolak pesan error, file **TIDAK TER-COPY** ke folder `uploads/` | ✅ LULUS |
| 17 | Injection Tag `<script>alert(1)</script>` | Script **TIDAK DIEKSEKUSI** di browser, ter-escape (`&lt;script&gt;`) via `e()` / `htmlspecialchars()` | ✅ LULUS |

---

## 3. Penyesuaian Defensive Code yang Dilakukan

Berdasarkan temuan selama pengujian, dilakukan 2 perbaikan defensive code:

1. **`includes/functions.php`**:
   - Refactor fungsi `uploadDanCompressFoto()` dengan mengekstrak fungsi murni `hitungDimensiResize()` agar bisa di-unit-test secara terpisah.
2. **`public/produk-detail.php`**:
   - Menambahkan pengecekan ketersediaan nomor WA (`$hasWA`). Jika nomor WA kosong, tombol WA otomatis disembunyikan dan diganti dengan teks fallback *"Hubungi penjual melalui alamat toko"*.

---

## 4. Cara Menjalankan Test Suite Ulang

### Unit Testing (PHPUnit):
```bash
C:\xampp\php\php.exe vendor/phpunit/phpunit/phpunit tests/Unit
```

### E2E Testing (Playwright):
```bash
$env:Path += ";C:\Program Files\nodejs"; & "C:\Program Files\nodejs\npx.cmd" playwright test
```

---

## 5. Kesimpulan & Kesiapan Deploy

Sistem **UMKM Desa Bantarsari** telah dinyatakan **LULUS 100%** pada seluruh skenario pengujian otomatis (Unit, Alur Publik, Alur Admin, Mobile Responsiveness, dan Keamanan Dasar).

🚀 **Rekomendasi:** Aplikasi sudah **SIAP DIPROSES UNTUK DEPLOYMENT / UPLOAD KE INFINITYFREE**.
