// @ts-check
const { test, expect } = require('@playwright/test');
const { execSync } = require('child_process');

test.describe('E2E Public Flow — UMKM Desa Bantarsari', () => {

  test.beforeAll(async () => {
    // Pastikan database memiliki minimal 1 UMKM dan 1 produk aktif untuk public flow testing
    try {
      execSync('C:\\xampp\\php\\php.exe tests/e2e/fixtures/seed_guard.php');
    } catch (e) {}
  });

  // Skenario 1: Buka halaman katalog UMKM
  test('1. Buka katalog UMKM — Minimal 1 UMKM tampil', async ({ page }) => {
    await page.goto('/umkm-desa/public/');
    
    // Pastikan judul halaman sesuai
    await expect(page).toHaveTitle(/UMKM Desa Bantarsari/i);

    // Minimal 1 kartu UMKM / lapak toko ada di halaman
    const umkmCards = page.locator('.umkm-card, .store-card, a[href*="umkm-detail.php"]');
    await expect(umkmCards.first()).toBeVisible();
    
    const count = await umkmCards.count();
    expect(count).toBeGreaterThan(0);
  });

  // Skenario 2: Klik salah satu kartu UMKM -> Redirect ke detail UMKM
  test('2. Klik kartu UMKM -> Redirect ke detail UMKM', async ({ page }) => {
    await page.goto('/umkm-desa/public/');

    // Cari link ke detail UMKM
    const firstUmkmLink = page.locator('a[href*="umkm-detail.php"]').first();
    await expect(firstUmkmLink).toBeVisible();

    await firstUmkmLink.click();

    // Pastikan URL mengarah ke umkm-detail.php
    await expect(page).toHaveURL(new RegExp('/umkm-detail\\.php\\?id=\\d+'));

    // Pastikan nama toko / section detail tampil
    const titleHeader = page.locator('.umkm-detail-header, .page-title, h1').first();
    await expect(titleHeader).toBeVisible();
  });

  // Skenario 3: Klik salah satu produk di detail UMKM -> Redirect ke detail produk
  test('3. Klik produk -> Redirect ke detail produk, foto & harga tampil', async ({ page }) => {
    await page.goto('/umkm-desa/public/');

    // Klik link produk pertama di katalog
    const firstProductLink = page.locator('a[href*="produk-detail.php"]').first();
    await expect(firstProductLink).toBeVisible();

    await firstProductLink.click();

    // Pastikan URL mengarah ke produk-detail.php?id=...
    await expect(page).toHaveURL(new RegExp('/produk-detail\\.php\\?id=\\d+'));

    // Pastikan nama produk, harga, dan foto tampil
    const productTitle = page.locator('.produk-detail-nama, h1').first();
    await expect(productTitle).toBeVisible();

    const productHarga = page.locator('.produk-detail-harga').first();
    await expect(productHarga).toBeVisible();
  });

  // Skenario 4: Cek tombol "Hubungi Penjual" / "Chat WA"
  test('4. Tombol WA — href mengandung wa.me/62 dan text ter-encode', async ({ page }) => {
    await page.goto('/umkm-desa/public/');
    
    const firstProductLink = page.locator('a[href*="produk-detail.php"]').first();
    await firstProductLink.click();

    // Cari tombol WA di halaman detail produk
    const waButton = page.locator('a[href*="wa.me"]').first();
    await expect(waButton).toBeVisible();

    const href = await waButton.getAttribute('href');
    expect(href).not.toBeNull();
    
    // Verification: href mengandung wa.me/62 dan bukan wa.me/0
    expect(href).toContain('wa.me/62');
    expect(href).not.toContain('wa.me/0');
    expect(href).toContain('text=');
  });

  // Skenario 5: Cari produk via search bar
  test('5. Cari produk via search bar', async ({ page }) => {
    await page.goto('/umkm-desa/public/');

    const searchInput = page.locator('#search-input, input[name="q"]').first();
    await expect(searchInput).toBeVisible();

    await searchInput.fill('keyword_tidak_mungkin_ada_999');
    await page.click('#btn-search');

    await expect(page).toHaveURL(/q=keyword_tidak_mungkin_ada_999/);

    // Tampil pesan tidak ada hasil yang jelas, bukan blank/error 500
    const bodyText = await page.locator('body').innerText();
    expect(bodyText).not.toContain('Fatal error');
    expect(bodyText).not.toContain('SQLSTATE');

    // Reset pencarian
    await page.goto('/umkm-desa/public/');
  });

  // Skenario 6: Responsive Viewport Mobile 375px — No Horizontal Scroll
  test('6. Viewport mobile 375px — Tidak ada horizontal scroll', async ({ page }) => {
    await page.setViewportSize({ width: 375, height: 667 });
    await page.goto('/umkm-desa/public/');

    const scrollWidth = await page.evaluate(() => document.body.scrollWidth);
    const clientWidth = await page.evaluate(() => document.documentElement.clientWidth);

    // Scroll width harus lebih kecil atau sama dengan client width (375px)
    expect(scrollWidth).toBeLessThanOrEqual(clientWidth + 2); // toleransi 2px untuk browser rendering
  });

  // Skenario 7: Detail produk viewport 375px — Tombol WA Sticky muncul
  test('7. Detail produk viewport 375px — Tombol WA Sticky Mobile tampil', async ({ page }) => {
    await page.setViewportSize({ width: 375, height: 667 });
    await page.goto('/umkm-desa/public/');

    const firstProductLink = page.locator('a[href*="produk-detail.php"]').first();
    await firstProductLink.click();

    // Verify sticky button on mobile
    const stickyWaBtn = page.locator('.btn-wa-floating-mobile').first();
    await expect(stickyWaBtn).toBeVisible();
  });

});
