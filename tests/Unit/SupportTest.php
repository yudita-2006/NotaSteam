<?php

namespace Tests\Unit;

use App\Models\Transaksi;
use App\Support\PlatNomor;
use App\Support\Rupiah;
use PHPUnit\Framework\TestCase;

class SupportTest extends TestCase
{
    public function test_plat_nomor_dinormalisasi_menjadi_format_kapita_dengan_spasi()
    {
        $this->assertSame('B 1234 XYZ', PlatNomor::normalize('b1234xyz'));
        $this->assertSame('B 1234 XYZ', PlatNomor::normalize(' b-1234-xyz '));
        $this->assertSame('B 1234 XYZ', PlatNomor::normalize('B   1234   XYZ'));
    }

    public function test_plat_nomor_kosong_tetap_aman()
    {
        $this->assertSame('', PlatNomor::normalize(null));
        $this->assertSame('', PlatNomor::normalize('   '));
        $this->assertSame('', PlatNomor::compact(' - '));
    }

    public function test_format_rupiah_tanpa_desimal()
    {
        $this->assertSame('Rp 15.000', Rupiah::format(15000));
        $this->assertSame('Rp 0', Rupiah::format(0));
        $this->assertSame('Rp 0', Rupiah::format(null));
    }

    public function test_label_dan_perhitungan_transaksi()
    {
        $transaksi = new Transaksi([
            'status' => Transaksi::STATUS_MENUNGGU_VERIFIKASI,
            'metode_pembayaran' => Transaksi::METODE_DIGITAL,
            'total_bayar' => 15000,
            'jumlah_bayar' => 20000,
        ]);

        $this->assertSame('Menunggu Verifikasi', $transaksi->status_label);
        $this->assertSame('Digital/Transfer', $transaksi->metode_pembayaran_label);
        $this->assertSame(5000, $transaksi->kembalian);
        $this->assertTrue($transaksi->isAktif());
        $this->assertTrue($transaksi->isMenungguVerifikasi());
        $this->assertFalse($transaksi->isLunas());
    }
}
