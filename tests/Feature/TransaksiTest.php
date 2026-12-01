<?php

namespace Tests\Feature;

use App\Models\JenisMotor;
use App\Models\Layanan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransaksiTest extends TestCase
{
    use RefreshDatabase;

    private function kasir(): User
    {
        return User::factory()->kasir()->create();
    }

    private function master(): array
    {
        $motor = JenisMotor::create([
            'nama_jenis' => 'Motor Matic',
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

    public function test_kasir_dapat_membuat_transaksi()
    {
        $kasir = $this->kasir();
        [$motor] = $this->master();

        $response = $this->actingAs($kasir)->post(route('kasir.transaksi.store'), [
            'jenis_motor_id' => $motor->id,
            'plat_nomor' => 'b1234xyz',
        ]);

        $transaksi = Transaksi::first();

        $response->assertRedirect(route('kasir.transaksi.pembayaran', $transaksi));
        $this->assertSame('B 1234 XYZ', $transaksi->plat_nomor);
        $this->assertSame(Transaksi::STATUS_MENUNGGU_PEMBAYARAN, $transaksi->status);
        $this->assertSame(15000, $transaksi->total_bayar);
        $this->assertSame($kasir->id, $transaksi->user_id);
        $this->assertStringStartsWith('NS-' . now()->format('Ymd') . '-', $transaksi->no_nota);
    }

    public function test_plat_nomor_wajib_diisi()
    {
        $kasir = $this->kasir();
        [$motor] = $this->master();

        $this->actingAs($kasir)
            ->post(route('kasir.transaksi.store'), [
                'jenis_motor_id' => $motor->id,
                'plat_nomor' => '',
            ])
            ->assertSessionHasErrors('plat_nomor');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_transaksi_aktif_dengan_plat_sama_ditolak()
    {
        $kasir = $this->kasir();
        [$motor] = $this->master();

        $this->actingAs($kasir)->post(route('kasir.transaksi.store'), [
            'jenis_motor_id' => $motor->id,
            'plat_nomor' => 'B 1234 XYZ',
        ]);

        $this->actingAs($kasir)
            ->post(route('kasir.transaksi.store'), [
                'jenis_motor_id' => $motor->id,
                'plat_nomor' => 'b1234xyz',
            ])
            ->assertSessionHasErrors('plat_nomor');

        $this->assertDatabaseCount('transaksi', 1);
    }

    public function test_plat_sama_boleh_digunakan_setelah_transaksi_lunas()
    {
        $kasir = $this->kasir();
        [$motor] = $this->master();

        $transaksi = Transaksi::create([
            'no_nota' => 'NS-20261201-0001',
            'tanggal' => now(),
            'plat_nomor' => 'B 1234 XYZ',
            'jenis_motor_id' => $motor->id,
            'layanan_id' => $motor->layanan->id,
            'metode_pembayaran' => Transaksi::METODE_TUNAI,
            'status' => Transaksi::STATUS_LUNAS,
            'total_bayar' => 15000,
            'jumlah_bayar' => 15000,
            'user_id' => $kasir->id,
        ]);

        $this->assertTrue($transaksi->isLunas());

        $this->actingAs($kasir)
            ->post(route('kasir.transaksi.store'), [
                'jenis_motor_id' => $motor->id,
                'plat_nomor' => 'B1234XYZ',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('transaksi', 2);
    }

    public function test_pembayaran_tunai_kurang_ditolak()
    {
        $kasir = $this->kasir();
        [$motor] = $this->master();

        $this->actingAs($kasir)->post(route('kasir.transaksi.store'), [
            'jenis_motor_id' => $motor->id,
            'plat_nomor' => 'B 1234 XYZ',
        ]);

        $transaksi = Transaksi::first();

        $this->actingAs($kasir)
            ->from(route('kasir.transaksi.pembayaran', $transaksi))
            ->post(route('kasir.transaksi.bayar-tunai', $transaksi), [
                'jumlah_bayar' => 10000,
            ])
            ->assertSessionHasErrors('jumlah_bayar');

        $this->assertSame(Transaksi::STATUS_MENUNGGU_PEMBAYARAN, $transaksi->fresh()->status);
    }

    public function test_pembayaran_tunai_menjadikan_transaksi_lunas()
    {
        $kasir = $this->kasir();
        [$motor] = $this->master();

        $this->actingAs($kasir)->post(route('kasir.transaksi.store'), [
            'jenis_motor_id' => $motor->id,
            'plat_nomor' => 'B 1234 XYZ',
        ]);

        $transaksi = Transaksi::first();

        $this->actingAs($kasir)
            ->post(route('kasir.transaksi.bayar-tunai', $transaksi), [
                'jumlah_bayar' => 20000,
            ])
            ->assertRedirect(route('kasir.transaksi.lunas', $transaksi));

        $transaksi->refresh();

        $this->assertSame(Transaksi::STATUS_LUNAS, $transaksi->status);
        $this->assertSame(Transaksi::METODE_TUNAI, $transaksi->metode_pembayaran);
        $this->assertSame(20000, $transaksi->jumlah_bayar);
        $this->assertSame(5000, $transaksi->kembalian);
        $this->assertSame($kasir->id, $transaksi->verified_by);
        $this->assertNotNull($transaksi->verified_at);
    }

    public function test_pembayaran_digital_harus_diverifikasi_manual()
    {
        $kasir = $this->kasir();
        [$motor] = $this->master();

        $this->actingAs($kasir)->post(route('kasir.transaksi.store'), [
            'jenis_motor_id' => $motor->id,
            'plat_nomor' => 'B 1234 XYZ',
        ]);

        $transaksi = Transaksi::first();

        $this->actingAs($kasir)
            ->from(route('kasir.transaksi.pembayaran', $transaksi))
            ->post(route('kasir.transaksi.pilih-digital', $transaksi))
            ->assertRedirect(route('kasir.transaksi.pembayaran', $transaksi));

        $transaksi->refresh();

        $this->assertSame(Transaksi::STATUS_MENUNGGU_VERIFIKASI, $transaksi->status);
        $this->assertSame(Transaksi::METODE_DIGITAL, $transaksi->metode_pembayaran);

        $this->actingAs($kasir)
            ->post(route('kasir.transaksi.verifikasi', $transaksi))
            ->assertRedirect(route('kasir.transaksi.lunas', $transaksi));

        $transaksi->refresh();

        $this->assertSame(Transaksi::STATUS_LUNAS, $transaksi->status);
        $this->assertSame($kasir->id, $transaksi->verified_by);
    }

    public function test_verifikasi_ditolak_jika_belum_memilih_digital()
    {
        $kasir = $this->kasir();
        [$motor] = $this->master();

        $this->actingAs($kasir)->post(route('kasir.transaksi.store'), [
            'jenis_motor_id' => $motor->id,
            'plat_nomor' => 'B 1234 XYZ',
        ]);

        $transaksi = Transaksi::first();

        $this->actingAs($kasir)
            ->from(route('kasir.transaksi.pembayaran', $transaksi))
            ->post(route('kasir.transaksi.verifikasi', $transaksi))
            ->assertSessionHas('error');

        $this->assertSame(Transaksi::STATUS_MENUNGGU_PEMBAYARAN, $transaksi->fresh()->status);
    }

    public function test_nota_hanya_tersedia_untuk_transaksi_lunas()
    {
        $kasir = $this->kasir();
        [$motor] = $this->master();

        $this->actingAs($kasir)->post(route('kasir.transaksi.store'), [
            'jenis_motor_id' => $motor->id,
            'plat_nomor' => 'B 1234 XYZ',
        ]);

        $transaksi = Transaksi::first();

        $this->actingAs($kasir)
            ->get(route('kasir.transaksi.nota', $transaksi))
            ->assertRedirect(route('kasir.transaksi.pembayaran', $transaksi));

        $transaksi->update(['status' => Transaksi::STATUS_LUNAS]);

        $this->actingAs($kasir)
            ->get(route('kasir.transaksi.nota', $transaksi))
            ->assertOk()
            ->assertSee($transaksi->no_nota);
    }

    public function test_owner_tidak_dapat_membuat_transaksi()
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)
            ->get(route('kasir.transaksi.create'))
            ->assertForbidden();
    }

    public function test_transaksi_tersimpan_dapat_dilihat()
    {
        $kasir = $this->kasir();
        [$motor] = $this->master();

        $this->actingAs($kasir)->post(route('kasir.transaksi.store'), [
            'jenis_motor_id' => $motor->id,
            'plat_nomor' => 'B 1234 XYZ',
        ]);

        $this->actingAs($kasir)
            ->get(route('kasir.transaksi.index'))
            ->assertOk()
            ->assertSee('B 1234 XYZ');
    }

    public function test_transaksi_tersimpan_dapat_dicari_berdasarkan_plat_nomor()
    {
        $kasir = $this->kasir();
        [$motor] = $this->master();

        foreach (['B 1234 XYZ', 'D 8888 ABC'] as $plat) {
            $this->actingAs($kasir)->post(route('kasir.transaksi.store'), [
                'jenis_motor_id' => $motor->id,
                'plat_nomor' => $plat,
            ]);
        }

        $this->actingAs($kasir)
            ->get(route('kasir.transaksi.index', ['q' => '1234']))
            ->assertOk()
            ->assertSee('B 1234 XYZ')
            ->assertDontSee('D 8888 ABC');
    }

    public function test_pencarian_transaksi_kosong_menampilkan_pesan()
    {
        $kasir = $this->kasir();

        $this->actingAs($kasir)
            ->get(route('kasir.transaksi.index', ['q' => 'TIDAKADA']))
            ->assertOk()
            ->assertSee('Transaksi tidak ditemukan');
    }

    public function test_pembayaran_tunai_ditolak_setelah_memilih_digital()
    {
        $kasir = $this->kasir();
        [$motor] = $this->master();

        $this->actingAs($kasir)->post(route('kasir.transaksi.store'), [
            'jenis_motor_id' => $motor->id,
            'plat_nomor' => 'B 1234 XYZ',
        ]);

        $transaksi = Transaksi::first();

        $this->actingAs($kasir)->post(route('kasir.transaksi.pilih-digital', $transaksi));

        $this->actingAs($kasir)
            ->from(route('kasir.transaksi.pembayaran', $transaksi))
            ->post(route('kasir.transaksi.bayar-tunai', $transaksi), [
                'jumlah_bayar' => 20000,
            ])
            ->assertSessionHas('error');

        $this->assertSame(Transaksi::STATUS_MENUNGGU_VERIFIKASI, $transaksi->fresh()->status);
    }
}
