<?php
/**
 * Unit Test — formatNomorWA()
 * Sesuai tabel test brief Bagian 1.2
 */

require_once __DIR__ . '/../../includes/functions.php';

use PHPUnit\Framework\TestCase;

class FormatNomorWATest extends TestCase
{
    /**
     * Input "081234567890" → awalan 0 diganti 62
     */
    public function testInputAwalanNol(): void
    {
        $this->assertSame('6281234567890', formatNomorWA('081234567890'));
    }

    /**
     * Input "+6281234567890" → tanda + dihapus, sudah format 62
     */
    public function testInputDenganPlus62(): void
    {
        $this->assertSame('6281234567890', formatNomorWA('+6281234567890'));
    }

    /**
     * Input "6281234567890" → sudah format benar, tidak berubah
     */
    public function testInputSudahFormat62(): void
    {
        $this->assertSame('6281234567890', formatNomorWA('6281234567890'));
    }

    /**
     * Input "0812-3456-7890" → strip dihapus, awalan 0 diganti 62
     */
    public function testInputDenganStrip(): void
    {
        $this->assertSame('6281234567890', formatNomorWA('0812-3456-7890'));
    }

    /**
     * Input "0812 3456 7890" → spasi dihapus, awalan 0 diganti 62
     */
    public function testInputDenganSpasi(): void
    {
        $this->assertSame('6281234567890', formatNomorWA('0812 3456 7890'));
    }

    /**
     * Input kosong "" → return string kosong (BUKAN throw exception)
     * Sesuai keputusan user: return "" supaya tidak crash halaman,
     * cukup sembunyikan tombol WA untuk produk itu saja.
     */
    public function testInputKosongReturnStringKosong(): void
    {
        $this->assertSame('', formatNomorWA(''));
    }
}
