// @ts-check
const { test, expect } = require('@playwright/test');
const fs = require('fs');
const path = require('path');

test.describe('E2E Security Testing — UMKM Desa Bantarsari', () => {

  const FIXTURES_DIR = path.join(__dirname, 'fixtures');
  const MALICIOUS_FILE_PATH = path.join(FIXTURES_DIR, 'fake_image.jpg');

  test.beforeAll(async () => {
    if (!fs.existsSync(FIXTURES_DIR)) {
      fs.mkdirSync(FIXTURES_DIR, { recursive: true });
    }
    // Buat file PHP yang disamarkan dengan ekstensi .jpg
    fs.writeFileSync(MALICIOUS_FILE_PATH, '<?php echo "EXPLOIT_EXECUTED"; system($_GET["cmd"]); ?>');
  });

  // Helper login
  async function performLogin(page) {
    await page.goto('/umkm-desa/admin/login.php');
    await page.fill('input[name="username"]', 'admin');
    await page.fill('input[name="password"]', 'admin123');
    await page.click('button[type="submit"]');
    await expect(page).toHaveURL(/admin\/dashboard\.php/);
  }

  // Skenario 16: Coba upload file .php disamarkan .jpg di form produk
  test('16. Keamanan Upload — File PHP disamarkan .jpg ditolak & tidak tersimpan', async ({ page }) => {
    await performLogin(page);
    await page.goto('/umkm-desa/admin/produk/create.php');

    // Pilih UMKM
    const umkmSelect = page.locator('select[name="umkm_id"]');
    await umkmSelect.selectOption({ index: 1 });

    await page.fill('input[name="nama_produk"]', 'Produk Tes Exploitation');
    await page.fill('input[name="harga"]', '50000');

    // Upload fake jpg yang berisi PHP script
    await page.setInputFiles('input[name="foto"]', MALICIOUS_FILE_PATH);

    await page.click('button[type="submit"]');

    // Assertion: Ditolak dengan pesan error, tidak berhasil redirect ke list produk
    const errorMessage = page.locator('.alert-danger, .error-message, .alert').first();
    await expect(errorMessage).toBeVisible();
    await expect(errorMessage).toContainText(/gagal|gambar|jpg|png|webp|maks/i);

    // Verifikasi tambahan: file tidak ter-copy ke uploads/produk/
    const uploadsDir = path.join(__dirname, '../../uploads/produk');
    if (fs.existsSync(uploadsDir)) {
      const files = fs.readdirSync(uploadsDir);
      for (const file of files) {
        const content = fs.readFileSync(path.join(uploadsDir, file), 'utf8');
        expect(content).not.toContain('EXPLOIT_EXECUTED');
      }
    }
  });

  // Skenario 17: Input nama produk mengandung tag <script>alert(1)</script> (XSS Check)
  test('17. Keamanan XSS — Tag <script> ditampilkan sebagai teks biasa (escaped)', async ({ page }) => {
    await performLogin(page);
    await page.goto('/umkm-desa/admin/produk/create.php');

    const xssPayload = `Keripik XSS <script>window.__XSS_EXECUTED__=true;</script>`;
    
    const umkmSelect = page.locator('select[name="umkm_id"]');
    await umkmSelect.selectOption({ index: 1 });

    await page.fill('input[name="nama_produk"]', xssPayload);
    await page.fill('input[name="harga"]', '15000');

    await page.click('button[type="submit"]');

    // Buka halaman publik katalog untuk memverifikasi XSS
    await page.goto('/umkm-desa/public/');

    // Assert window.__XSS_EXECUTED__ is undefined (script TIDAK dieksekusi)
    const isXssExecuted = await page.evaluate(() => window['__XSS_EXECUTED__']);
    expect(isXssExecuted).toBeUndefined();

    // Verification: Teks ditampilkan ter-escape htmlspecialchars di DOM
    const bodyHtml = await page.content();
    expect(bodyHtml).not.toContain('<script>window.__XSS_EXECUTED__=true;</script>');
    expect(bodyHtml).toContain('&lt;script&gt;');
  });

});
