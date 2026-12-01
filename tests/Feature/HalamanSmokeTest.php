<?php

namespace Tests\Feature;

use App\Models\JenisMotor;
use App\Models\Layanan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanSmokeTest extends TestCase
{
    use RefreshDatabase;

    private function master(): array
    {
        $motor = JenisMotor::firstOrCreate(
            ['nama_jenis' => 'Motor Matic'],
            ['deskripsi' => 'Matic 110-125cc', 'is_active' => true]
        );

        $layanan = Layanan::firstOrCreate(
            ['jenis_motor_id' => $motor->id],
            ['nama_layanan' => 'Cuci Bersih', 'harga' => 15000, 'is_active' => true]
        );

        return [$motor, $layanan];
    }

    private function transaksi(User $kasir, array $atribut = []): Transaksi
    {
        [$motor, $layanan] = $this->master();

        return Transaksi::create(array_merge([
            'no_nota' => 'NS-' . now()->format('Ymd') . '-' . str_pad((string) (Transaksi::count() + 1), 4, '0', STR_PAD_LEFT),
            'tanggal' => now(),
            'plat_nomor' => 'B 1234 XYZ',
            'jenis_motor_id' => $motor->id,
            'layanan_id' => $layanan->id,
            'status' => Transaksi::STATUS_MENUNGGU_PEMBAYARAN,
            'total_bayar' => 15000,
            'user_id' => $kasir->id,
        ], $atribut));
    }

    public function test_seluruh_halaman_kasir_dapat_dirender()
    {
        $kasir = User::factory()->kasir()->create();

        $aktif = $this->transaksi($kasir, ['plat_nomor' => 'B 1111 AAA']);

        $lunas = $this->transaksi($kasir, [
            'plat_nomor' => 'B 2222 BBB',
            'metode_pembayaran' => Transaksi::METODE_TUNAI,
            'status' => Transaksi::STATUS_LUNAS,
            'jumlah_bayar' => 20000,
            'verified_at' => now(),
            'verified_by' => $kasir->id,
        ]);

        $this->actingAs($kasir)->get(route('kasir.dashboard'))->assertOk()->assertSee('Panel Kasir');
        $this->actingAs($kasir)->get(route('kasir.transaksi.create'))->assertOk()->assertSee('Pilih jenis motor');
        $this->actingAs($kasir)->get(route('kasir.transaksi.index'))->assertOk()->assertSee('Transaksi Tersimpan');
        $this->actingAs($kasir)->get(route('kasir.transaksi.pembayaran', $aktif))->assertOk()->assertSee('Pembayaran');
        $this->actingAs($kasir)->get(route('kasir.transaksi.lunas', $lunas))->assertOk()->assertSee('Transaksi sudah lunas');
        $this->actingAs($kasir)->get(route('kasir.transaksi.nota', $lunas))->assertOk()->assertSee($lunas->no_nota);
    }

    public function test_seluruh_halaman_owner_dapat_dirender()
    {
        $owner = User::factory()->owner()->create();
        $kasir = User::factory()->kasir()->create();

        [$motor] = $this->master();
        $this->transaksi($kasir, [
            'metode_pembayaran' => Transaksi::METODE_TUNAI,
            'status' => Transaksi::STATUS_LUNAS,
            'jumlah_bayar' => 20000,
            'verified_at' => now(),
            'verified_by' => $kasir->id,
        ]);

        $this->actingAs($owner)->get(route('owner.dashboard'))->assertOk()->assertSee('Ringkasan Bisnis');
        $this->actingAs($owner)->get(route('owner.laporan.index'))->assertOk()->assertSee('Laporan Pendapatan');
        $this->actingAs($owner)->get(route('owner.jenis-layanan.index'))->assertOk()->assertSee('Master Layanan');
        $this->actingAs($owner)->get(route('owner.jenis-layanan.create'))->assertOk()->assertSee('Tambah Jenis Motor');
        $this->actingAs($owner)->get(route('owner.jenis-layanan.edit', $motor))->assertOk()->assertSee('Edit Jenis Motor');
        $this->actingAs($owner)->get(route('owner.akun.edit'))->assertOk()->assertSee('Akun Owner');
    }

    public function test_halaman_login_dapat_dirender_untuk_tamu()
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Silakan masuk')
            ->assertSee('Lupa Password?');
    }
}
