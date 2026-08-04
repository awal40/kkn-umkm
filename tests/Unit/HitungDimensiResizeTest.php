<?php
/**
 * Unit Test — hitungDimensiResize()
 * Sesuai tabel test brief Bagian 1.3
 */

require_once __DIR__ . '/../../includes/functions.php';

use PHPUnit\Framework\TestCase;

class HitungDimensiResizeTest extends TestCase
{
    /**
     * Gambar 3000x4000 (portrait) dengan maxWidth 800
     * Target: width = 800, height = 1067 (round(4000 * 800 / 3000) = 1066.666... => 1067)
     */
    public function testResizePortraitBesar(): void
    {
        $result = hitungDimensiResize(3000, 4000, 800);
        $this->assertSame(800, $result['width']);
        $this->assertSame(1067, $result['height']);
    }

    /**
     * Gambar 600x400 (lebih kecil dari maxWidth 800)
     * Target: tidak di-resize, tetap 600x400
     */
    public function testLebarLebihKecilDariMax(): void
    {
        $result = hitungDimensiResize(600, 400, 800);
        $this->assertSame(600, $result['width']);
        $this->assertSame(400, $result['height']);
    }

    /**
     * Gambar 4000x2000 (landscape) dengan maxWidth 800
     * Target: width = 800, height = 400
     */
    public function testResizeLandscapeBesar(): void
    {
        $result = hitungDimensiResize(4000, 2000, 800);
        $this->assertSame(800, $result['width']);
        $this->assertSame(400, $result['height']);
    }
}
