# TESTING BRIEF — Sistem "UMKM Desa" Bantarsari
**Untuk: AI Coding Agent (Antigravity IDE — Gemini/Opus)**
**Konteks: Aplikasi sudah selesai dibangun & berjalan lokal di XAMPP. Brief ini untuk menyiapkan automated testing SEBELUM deploy ke InfinityFree.**

---

## 0. Instruksi untuk Agent

Codebase sudah ada dan berjalan di `http://localhost/umkm-desa/` (sesuaikan path sebenarnya di project). Tugasmu: **tambahkan** test suite (unit + E2E) ke project ini tanpa mengubah logika aplikasi yang sudah berfungsi — kecuali jika suatu fungsi perlu di-refactor ringan supaya bisa dites (lihat Bagian 1.3), dan itu WAJIB dilaporkan ke user sebelum dilakukan, bukan diam-diam diubah.

Setelah test ditulis, **jalankan sendiri via terminal**, baca hasilnya, dan kalau ada test yang gagal karena bug asli di aplikasi (bukan salah tulis test), laporkan bug tersebut ke user dengan detail sebelum memperbaikinya.

---

## 1. Unit Testing — PHPUnit

### 1.1 Setup
```bash
composer require --dev phpunit/phpunit
```
Buat `phpunit.xml` di root project, folder `tests/Unit/`.

### 1.2 Kasus Test Wajib: `formatNomorWA()`

| Input | Expected Output |
|---|---|
| `"081234567890"` | `"6281234567890"` |
| `"+6281234567890"` | `"6281234567890"` |
| `"6281234567890"` | `"6281234567890"` |
| `"0812-3456-7890"` | `"6281234567890"` |
| `"0812 3456 7890"` | `"6281234567890"` |
| `""` (kosong) | tentukan perilaku yang diharapkan — return string kosong atau throw exception? **Tanyakan ke user kalau belum jelas di kode aslinya, jangan asumsi sendiri** |

### 1.3 Kasus Test: Logika Resize/Compress Foto

Fungsi `uploadDanCompressFoto()` di brief awal digabung dengan proses I/O (`$_FILES`, simpan ke disk) sehingga sulit dites langsung sebagai unit test murni. **Jika kondisi ini ditemukan di kode aktual:**
- Pisahkan logika kalkulasi (mis. fungsi `hitungDimensiResize($lebarAsli, $tinggiAsli, $maxWidth)` yang murni menghitung dimensi baru tanpa I/O) dari fungsi upload utuh
- Test fungsi kalkulasi murni ini, BUKAN keseluruhan proses upload (itu bagian E2E)
- Laporkan refactor ini ke user sebagai perubahan struktur kode kecil, sertakan diff yang dilakukan

Kasus test kalkulasi resize:
| Dimensi Asli | maxWidth | Expected Output |
|---|---|---|
| 3000×4000 | 800 | 800×1067 (aspect ratio terjaga) |
| 600×400 (lebih kecil dari max) | 800 | tidak di-resize / tetap 600×400 |
| 4000×2000 | 800 | 800×400 |

### 1.4 Validasi MIME Type Upload
Test fungsi validasi tipe file (kalau ada fungsi terpisah): pastikan file `.php` yang di-rename jadi `.jpg` **ditolak** (validasi harus cek MIME asli via `finfo`, bukan cuma ekstensi nama file) — ini test keamanan penting, bukan sekadar formalitas.

**Jalankan:** `./vendor/bin/phpunit tests/Unit`

---

## 2. E2E Testing — Playwright

### 2.1 Setup
```bash
npm init playwright@latest
```
Pilih TypeScript atau JavaScript (bebas, sesuaikan kenyamanan agent), set `baseURL` di `playwright.config` ke `http://localhost/umkm-desa/` (folder `tests/e2e/`).

### 2.2 Skenario Test — Alur Publik

| # | Skenario | Assertion |
|---|---|---|
| 1 | Buka halaman katalog UMKM | Minimal 1 kartu UMKM tampil, badge "Lapak No." terlihat |
| 2 | Klik salah satu kartu UMKM | Redirect ke halaman detail UMKM dengan nama toko yang sesuai |
| 3 | Klik salah satu produk di detail UMKM | Redirect ke halaman detail produk, foto & harga tampil |
| 4 | Cek tombol "Hubungi Penjual" | `href` mengandung `wa.me/62` (bukan `wa.me/0` atau format salah) dan `text=` berisi nama produk yang ter-encode benar |
| 5 | Cari produk via search bar | Hasil pencarian sesuai keyword, hasil kosong tampil pesan yang jelas (bukan halaman blank/error) |
| 6 | Buka katalog di viewport 375px | Grid jadi 1 kolom, tidak ada horizontal scroll (`document.body.scrollWidth` ≤ viewport width) |
| 7 | Buka detail produk di viewport 375px | Tombol WA muncul sticky di bawah layar sesuai Bagian 3.8 brief desain |

### 2.3 Skenario Test — Alur Admin

| # | Skenario | Assertion |
|---|---|---|
| 8 | Login dengan kredensial salah | Pesan error muncul, tetap di halaman login |
| 9 | Login dengan kredensial benar | Redirect ke dashboard |
| 10 | Akses `admin/dashboard.php` tanpa login (langsung buka URL) | Redirect otomatis ke halaman login |
| 11 | Tambah UMKM baru lengkap (termasuk pilih titik di map picker) | Data muncul di list UMKM, koordinat tersimpan sesuai titik yang diklik |
| 12 | Tambah produk baru dengan upload foto besar (>2MB) | Produk tersimpan, foto ter-upload; **verifikasi ukuran file hasil di server ≤ target compress** (baca ukuran file via Node `fs.statSync` setelah tahu nama file tersimpan) |
| 13 | Edit produk, ganti foto | Foto lama di server terhapus (tidak ada file orphan tertinggal) |
| 14 | Hapus UMKM yang punya produk | Produk terkait ikut terhapus (cascade), tidak ada broken reference di halaman publik |
| 15 | Logout | Session berakhir, akses dashboard lagi otomatis redirect ke login |

### 2.4 Skenario Test — Keamanan Dasar

| # | Skenario | Assertion |
|---|---|---|
| 16 | Coba upload file `.php` disamarkan `.jpg` di form produk | Ditolak dengan pesan error, tidak tersimpan di folder `uploads/` |
| 17 | Input nama produk mengandung tag `<script>alert(1)</script>` | Saat ditampilkan di halaman publik, tampil sebagai teks biasa (bukan dieksekusi sebagai script — bukti `htmlspecialchars()` bekerja) |

**Jalankan:** `npx playwright test` — gunakan `npx playwright test --headed` saat development supaya agent (dan Anda) bisa lihat browsernya jalan, `npx playwright show-report` untuk lihat hasil lengkap termasuk screenshot test yang gagal.

---

## 3. Yang TIDAK Perlu Diotomasi (Cukup Manual Sekali)

- Uji visual halus (apakah warna/font sudah "terasa pas") — itu penilaian subjektif Anda, bukan assertion otomatis
- Deploy ke InfinityFree — free hosting tidak mendukung Node.js untuk menjalankan Playwright di server, jadi E2E test **hanya jalan di lokal (XAMPP)** sebagai gerbang sebelum deploy, bukan sesuatu yang dijalankan otomatis di hosting produksi
- Cek koordinat map picker presisi manual — cukup dites bahwa nilai lat/long tersimpan sesuai yang diklik, bukan validasi geografis

---

## 4. Alur Kerja yang Disarankan untuk Agent

1. Setup PHPUnit + Playwright (Bagian 1.1, 2.1)
2. Tulis seluruh test dari tabel di atas
3. Jalankan semua test
4. Untuk setiap test yang gagal: tentukan apakah gagal karena **bug di aplikasi** atau **salah tulis test** — laporkan ke user sebelum mengubah kode aplikasi
5. Setelah semua test hijau, laporkan ringkasan: berapa test unit + E2E yang jalan, apa saja yang sempat gagal dan sudah diperbaiki

---

## 5. Definition of Done

- [ ] Semua kasus di Bagian 1.2–1.4 (unit) dan 2.2–2.4 (E2E) punya test yang lulus
- [ ] Tidak ada bug keamanan ditemukan di skenario 16–17 (kalau ditemukan, ini prioritas tertinggi untuk diperbaiki sebelum deploy)
- [ ] Laporan ringkas hasil testing tersedia (bisa cukup output terminal `playwright show-report` + `phpunit` summary, tidak perlu dokumen formal terpisah)
- [ ] Baru setelah semua ini hijau, lanjut ke proses upload/deploy ke InfinityFree
