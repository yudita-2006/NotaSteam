<?php

namespace Tests\Feature;

use App\Models\JenisMotor;
use App\Models\Layanan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    private function master(): array
    {
        $motor = JenisMotor::create([
            'nama_jenis' => 'Matic Kecil',
            'deskripsi' => 'Matic 110-125cc',
            'is_active' => true,
        ]);

        $layanan = Layanan::create([
            'jenis_motor_id' => $motor->id,
            'nama_layanan' => 'Cuci Bersih',
            'harga' => 15000,
            'is_active' => true,
        ]);

        return [$motor, $layanan];
    }

    private function transaksi(User $kasir): Transaksi
    {
        [$motor, $layanan] = $this->master();

        return Transaksi::create([
            'no_nota' => 'NS-20261201-0001',
            'tanggal' => now(),
            'plat_nomor' => 'B 1234 XYZ',
            'jenis_motor_id' => $motor->id,
            'layanan_id' => $layanan->id,
            'status' => Transaksi::STATUS_MENUNGGU_PEMBAYARAN,
            'total_bayar' => 15000,
            'user_id' => $kasir->id,
        ]);
    }

    private function ownerRequests(JenisMotor $motor, Transaksi $transaksi): array
    {
        return [
            ['get', route('owner.dashboard')],
            ['get', route('owner.laporan.index')],
            ['delete', route('owner.laporan.destroy', $transaksi)],
            ['get', route('owner.jenis-layanan.index')],
            ['get', route('owner.jenis-layanan.create')],
            ['post', route('owner.jenis-layanan.store')],
            ['get', route('owner.jenis-layanan.edit', $motor)],
            ['put', route('owner.jenis-layanan.update', $motor)],
            ['patch', route('owner.jenis-layanan.status', $motor)],
            ['get', route('owner.akun.edit')],
            ['put', route('owner.akun.update')],
        ];
    }

    private function kasirRequests(Transaksi $transaksi): array
    {
        return [
            ['get', route('kasir.dashboard')],
            ['get', route('kasir.transaksi.index')],
            ['get', route('kasir.transaksi.create')],
            ['post', route('kasir.transaksi.store')],
            ['get', route('kasir.transaksi.pembayaran', $transaksi)],
            ['post', route('kasir.transaksi.bayar-tunai', $transaksi)],
            ['post', route('kasir.transaksi.pilih-digital', $transaksi)],
            ['post', route('kasir.transaksi.verifikasi', $transaksi)],
            ['get', route('kasir.transaksi.lunas', $transaksi)],
            ['get', route('kasir.transaksi.nota', $transaksi)],
        ];
    }

    public function test_kasir_tidak_dapat_mengakses_seluruh_route_owner()
    {
        $kasir = User::factory()->kasir()->create();
        $transaksi = $this->transaksi($kasir);
        $motor = $transaksi->jenisMotor;

        foreach ($this->ownerRequests($motor, $transaksi) as [$method, $uri]) {
            $this->actingAs($kasir)
                ->{$method}($uri)
                ->assertForbidden();
        }
    }

    public function test_owner_tidak_dapat_mengakses_seluruh_route_kasir()
    {
        $owner = User::factory()->owner()->create();
        $transaksi = $this->transaksi(User::factory()->kasir()->create());

        foreach ($this->kasirRequests($transaksi) as [$method, $uri]) {
            $this->actingAs($owner)
                ->{$method}($uri)
                ->assertForbidden();
        }
    }

    public function test_tamu_dialihkan_dari_seluruh_route_terlindungi()
    {
        $kasir = User::factory()->kasir()->create();
        $transaksi = $this->transaksi($kasir);
        $motor = $transaksi->jenisMotor;

        $requests = array_merge(
            $this->ownerRequests($motor, $transaksi),
            $this->kasirRequests($transaksi)
        );

        foreach ($requests as [$method, $uri]) {
            $this->{$method}($uri)->assertRedirect(route('login'));
        }
    }
}
