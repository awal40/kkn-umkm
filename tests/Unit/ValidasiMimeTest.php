<?php
/**
 * Unit Test — Validasi MIME Type Upload Foto
 * Sesuai brief Bagian 1.4: memastikan file .php yang di-rename .jpg ditolak.
 */

require_once __DIR__ . '/../../includes/functions.php';

use PHPUnit\Framework\TestCase;

class ValidasiMimeTest extends TestCase
{
    private string $tempDir;

    protected function setUp(): void
    {
        $this->tempDir = sys_get_temp_dir() . '/umkm_mime_tests_' . uniqid();
        if (!is_dir($this->tempDir)) {
            mkdir($this->tempDir, 0777, true);
        }
    }

    protected function tearDown(): void
    {
        // Cleanup file-file temp test
        if (is_dir($this->tempDir)) {
            $files = glob($this->tempDir . '/*');
            foreach ($files as $file) {
                if (is_file($file)) unlink($file);
            }
            rmdir($this->tempDir);
        }

        // Cleanup upload folder test jika terbuat
        $uploadTestFolder = __DIR__ . '/../../uploads/test_mime';
        if (is_dir($uploadTestFolder)) {
            $files = glob($uploadTestFolder . '/*');
            foreach ($files as $file) {
                if (is_file($file)) unlink($file);
            }
            rmdir($uploadTestFolder);
        }
    }

    /**
     * File PHP disamarkan sebagai image.jpg harus DITOLAK (return false)
     */
    public function testFilePhpDenganEkstensiJpgDitolak(): void
    {
        $fakeJpgPath = $this->tempDir . '/malicious_script.jpg';
        file_put_contents($fakeJpgPath, '<?php echo "evil script"; ?>');

        $fakeFile = [
            'name'     => 'malicious_script.jpg',
            'type'     => 'image/jpeg', // Disamarkan oleh browser/client
            'tmp_name' => $fakeJpgPath,
            'error'    => UPLOAD_ERR_OK,
            'size'     => filesize($fakeJpgPath)
        ];

        $result = uploadDanCompressFoto($fakeFile, 'uploads/test_mime');
        $this->assertFalse($result, 'File script PHP yang di-rename .jpg harus ditolak oleh finfo MIME check!');
    }

    /**
     * Gambar valid (JPEG asli) harus DITERIMA
     */
    public function testGambarValidDiterima(): void
    {
        $realJpgPath = $this->tempDir . '/real_image.jpg';
        
        // Buat gambar JPEG 100x100 asli pakai GD
        $img = imagecreatetruecolor(100, 100);
        $bgColor = imagecolorallocate($img, 34, 139, 34);
        imagefill($img, 0, 0, $bgColor);
        imagejpeg($img, $realJpgPath, 90);
        imagedestroy($img);

        $validFile = [
            'name'     => 'real_image.jpg',
            'type'     => 'image/jpeg',
            'tmp_name' => $realJpgPath,
            'error'    => UPLOAD_ERR_OK,
            'size'     => filesize($realJpgPath)
        ];

        $result = uploadDanCompressFoto($validFile, 'uploads/test_mime');
        $this->assertNotFalse($result, 'File JPEG asli harus diterima dan mengembalikan nama file tersimpan.');
    }
}
