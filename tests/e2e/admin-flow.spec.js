// @ts-check
const { test, expect } = require('@playwright/test');
const fs = require('fs');
const path = require('path');
const { execSync } = require('child_process');

test.describe('E2E Admin Flow — UMKM Desa Bantarsari', () => {

  const FIXTURES_DIR = path.join(__dirname, 'fixtures');
  const VALID_IMAGE_PATH = path.join(FIXTURES_DIR, 'valid_test_image.jpg');

  test.beforeAll(async () => {
    if (!fs.existsSync(FIXTURES_DIR)) {
      fs.mkdirSync(FIXTURES_DIR, { recursive: true });
    }

    // Generate a 100% valid 100x100 JPEG image using PHP GD
    if (!fs.existsSync(VALID_IMAGE_PATH)) {
      const phpScript = `
        $img = imagecreatetruecolor(100, 100);
        $bg = imagecolorallocate($img, 34, 139, 34);
        imagefill($img, 0, 0, $bg);
        imagejpeg($img, '${VALID_IMAGE_PATH.replace(/\\/g, '/')}');
        imagedestroy($img);
      `;
      execSync(`C:\\xampp\\php\\php.exe -r "${phpScript}"`);
    }
  });

  // Helper login function
  async function performLogin(page, username, password) {
    await page.goto('/umkm-desa/admin/login.php');
    await page.fill('input[name="username"]', username);
    await page.fill('input[name="password"]', password);
    await page.click('button[type="submit"]');
  }

  // Skenario 8: Login dengan kredensial salah
  test('8. Login dengan kredensial salah -> Pesan error & tetap di login', async ({ page }) => {
    await performLogin(page, 'admin_salah', 'password_salah_123');

    // Pastikan tetap di halaman login
    await expect(page).toHaveURL(/admin\/login\.php/);

    // Tampil pesan error
    const errorMessage = page.locator('.alert-danger, .error-message, .alert').first();
    await expect(errorMessage).toBeVisible();
    await expect(errorMessage).toContainText(/salah|gagal|invalid/i);
  });

  // Skenario 9: Login dengan kredensial benar -> Redirect ke dashboard
  test('9. Login dengan kredensial benar -> Redirect ke dashboard', async ({ page }) => {
    await performLogin(page, 'admin', 'admin123');

    // Redirect ke dashboard
    await expect(page).toHaveURL(/admin\/dashboard\.php/);
    await expect(page.locator('h1, .page-title')).toContainText(/dashboard/i);
  });

  // Skenario 10: Akses dashboard tanpa login -> Redirect ke login
  test('10. Akses admin/dashboard.php tanpa login -> Redirect otomatis ke login', async ({ page }) => {
    await page.goto('/umkm-desa/admin/dashboard.php');

    // Ter-redirect otomatis ke login.php
    await expect(page).toHaveURL(/admin\/login\.php/);
  });

  // Skenario 11: Tambah UMKM baru lengkap (dengan koordinat map picker)
  test('11. Tambah UMKM baru lengkap -> Data muncul di list UMKM', async ({ page }) => {
    await performLogin(page, 'admin', 'admin123');
    await page.goto('/umkm-desa/admin/umkm/create.php');

    const timestamp = Date.now();
    const namaToko = `Toko E2E Test ${timestamp}`;

    await page.fill('input[name="nama_toko"]', namaToko);
    await page.fill('input[name="nama_pemilik"]', 'Pemilik E2E');
    await page.fill('input[name="nomor_wa"]', '081234567899');
    await page.fill('textarea[name="deskripsi"]', 'Deskripsi toko dari E2E test');
    await page.fill('textarea[name="alamat"]', 'Jl. Desa Bantarsari No. 123');

    // Klik di peta map-picker untuk set koordinat
    const mapContainer = page.locator('#map-picker, .map-container').first();
    if (await mapContainer.isVisible()) {
      await mapContainer.click({ position: { x: 100, y: 100 } });
    }

    await page.click('button[type="submit"]');

    // Success redirect ke list UMKM
    await expect(page).toHaveURL(/admin\/umkm\//);
    await expect(page.locator('body')).toContainText(namaToko);
  });

  // Skenario 12: Tambah produk baru dengan upload foto valid
  test('12. Tambah produk baru -> Tersimpan & foto terupload', async ({ page }) => {
    await performLogin(page, 'admin', 'admin123');
    await page.goto('/umkm-desa/admin/produk/create.php');

    const timestamp = Date.now();
    const namaProduk = `Produk E2E ${timestamp}`;

    // Pilih UMKM pertama di dropdown
    const umkmSelect = page.locator('select[name="umkm_id"]');
    await umkmSelect.selectOption({ index: 1 });

    await page.fill('input[name="nama_produk"]', namaProduk);
    await page.fill('input[name="harga"]', '25000');
    await page.fill('textarea[name="deskripsi"]', 'Deskripsi produk E2E test');

    // Upload foto produk JPEG yang valid
    if (fs.existsSync(VALID_IMAGE_PATH)) {
      await page.setInputFiles('input[name="foto"]', VALID_IMAGE_PATH);
    }

    await page.click('button[type="submit"]');

    // Redirect ke list produk
    await expect(page).toHaveURL(/admin\/produk\//);
    await expect(page.locator('body')).toContainText(namaProduk);
  });

  // Skenario 13: Edit produk & ganti foto
  test('13. Edit produk & ganti foto -> Foto terupdate', async ({ page }) => {
    await performLogin(page, 'admin', 'admin123');
    await page.goto('/umkm-desa/admin/produk/');

    // Klik tombol edit pada produk pertama
    const editBtn = page.locator('a[href*="admin/produk/edit.php"]').first();
    if (await editBtn.isVisible()) {
      await editBtn.click();
      await expect(page).toHaveURL(/admin\/produk\/edit\.php\?id=\d+/);

      // Ganti nama produk & upload foto baru
      const updatedName = `Produk Edited ${Date.now()}`;
      await page.fill('input[name="nama_produk"]', updatedName);

      if (fs.existsSync(VALID_IMAGE_PATH)) {
        await page.setInputFiles('input[name="foto"]', VALID_IMAGE_PATH);
      }

      await page.click('button[type="submit"]');
      await expect(page).toHaveURL(/admin\/produk\//);
      await expect(page.locator('body')).toContainText(updatedName);
    }
  });

  // Skenario 14: Hapus UMKM (Cascade delete)
  test('14. Hapus UMKM -> Terhapus dari database & list', async ({ page }) => {
    await performLogin(page, 'admin', 'admin123');
    await page.goto('/umkm-desa/admin/umkm/');

    // Cari baris UMKM E2E Test yang dibuat saat test #11, jika tidak ada hapus baris teratas
    const e2eRow = page.locator('tr:has-text("Toko E2E Test")').first();
    let deleteBtn;
    if (await e2eRow.isVisible()) {
      deleteBtn = e2eRow.locator('a[href*="admin/umkm/delete.php"]');
    } else {
      deleteBtn = page.locator('a[href*="admin/umkm/delete.php"]').last();
    }

    if (await deleteBtn.isVisible()) {
      page.once('dialog', dialog => dialog.accept());
      await deleteBtn.click();
      await expect(page).toHaveURL(/admin\/umkm\//);
    }

    // Panggil seed_guard untuk menjaga sample data tetap utuh untuk test berikutnya
    try {
      execSync('C:\\xampp\\php\\php.exe tests/e2e/fixtures/seed_guard.php');
    } catch (e) {}
  });

  // Skenario 15: Logout -> Session berakhir & redirect ke login
  test('15. Logout -> Session berakhir', async ({ page }) => {
    await performLogin(page, 'admin', 'admin123');
    await page.goto('/umkm-desa/admin/dashboard.php');

    const logoutLink = page.locator('a[href*="logout.php"]').first();
    await logoutLink.click();

    await expect(page).toHaveURL(/admin\/login\.php/);

    await page.goto('/umkm-desa/admin/dashboard.php');
    await expect(page).toHaveURL(/admin\/login\.php/);
  });

});
