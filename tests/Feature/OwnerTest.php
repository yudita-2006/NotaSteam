<?php

namespace Tests\Feature;

use App\Models\JenisMotor;
use App\Models\Layanan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnerTest extends TestCase
{
    use RefreshDatabase;

    private function owner(): User
    {
        return User::factory()->owner()->create();
    }

    private function transaksi(User $kasir, array $atribut = []): Transaksi
    {
        $motor = JenisMotor::firstOrCreate(
            ['nama_jenis' => 'Motor Matic'],
            ['deskripsi' => 'Matic 110-125cc', 'is_active' => true]
        );

        $layanan = Layanan::firstOrCreate(
            ['jenis_motor_id' => $motor->id],
            ['nama_layanan' => 'Cuci Bersih', 'harga' => 15000, 'is_active' => true]
        );

        return Transaksi::create(array_merge([
            'no_nota' => 'NS-20261201-' . str_pad((string) (Transaksi::withTrashed()->count() + 1), 4, '0', STR_PAD_LEFT),
            'tanggal' => now(),
            'plat_nomor' => 'B 1234 XYZ',
            'jenis_motor_id' => $motor->id,
            'layanan_id' => $layanan->id,
            'metode_pembayaran' => Transaksi::METODE_TUNAI,
            'status' => Transaksi::STATUS_LUNAS,
            'total_bayar' => 15000,
            'jumlah_bayar' => 20000,
            'user_id' => $kasir->id,
        ], $atribut));
    }

    public function test_owner_dashboard_menampilkan_ringkasan_hari_ini()
    {
        $owner = $this->owner();
        $kasir = User::factory()->kasir()->create();

        $this->transaksi($kasir);

        $this->actingAs($owner)
            ->get(route('owner.dashboard'))
            ->assertOk()
            ->assertSee('Ringkasan Bisnis')
            ->assertSee('Rp 15.000');
    }

    public function test_owner_dapat_menambah_jenis_motor_dan_layanan()
    {
        $owner = $this->owner();

        $response = $this->actingAs($owner)->post(route('owner.jenis-layanan.store'), [
            'nama_jenis' => 'Motor Sport',
            'deskripsi' => 'Sport 150cc',
            'nama_layanan' => 'Cuci Salju',
            'harga' => 25000,
        ]);

        $response->assertRedirect(route('owner.jenis-layanan.index'));

        $motor = JenisMotor::where('nama_jenis', 'Motor Sport')->first();

        $this->assertNotNull($motor);
        $this->assertTrue($motor->is_active);
        $this->assertSame('Cuci Salju', $motor->layanan->nama_layanan);
        $this->assertSame(25000, $motor->layanan->harga);
        $this->assertTrue($motor->layanan->is_active);
    }

    public function test_nama_jenis_motor_harus_unik()
    {
        $owner = $this->owner();

        JenisMotor::create(['nama_jenis' => 'Motor Bebek', 'is_active' => true]);

        $this->actingAs($owner)
            ->post(route('owner.jenis-layanan.store'), [
                'nama_jenis' => 'Motor Bebek',
                'nama_layanan' => 'Cuci Bersih',
                'harga' => 15000,
            ])
            ->assertSessionHasErrors('nama_jenis');

        $this->assertSame(1, JenisMotor::count());
    }

    public function test_harga_negatif_ditolak()
    {
        $owner = $this->owner();

        $this->actingAs($owner)
            ->post(route('owner.jenis-layanan.store'), [
                'nama_jenis' => 'Motor Sport',
                'nama_layanan' => 'Cuci Salju',
                'harga' => -1000,
            ])
            ->assertSessionHasErrors('harga');

        $this->assertSame(0, JenisMotor::count());
    }

    public function test_owner_dapat_mengubah_data_master()
    {
        $owner = $this->owner();

        $motor = JenisMotor::create([
            'nama_jenis' => 'Motor Matic',
            'deskripsi' => 'Matic lama',
            'is_active' => true,
        ]);

        $motor->layanan()->create([
            'nama_layanan' => 'Cuci Biasa',
            'harga' => 15000,
            'is_active' => true,
        ]);

        $this->actingAs($owner)
            ->put(route('owner.jenis-layanan.update', $motor), [
                'nama_jenis' => 'Motor Matic Baru',
                'deskripsi' => 'Matic baru',
                'nama_layanan' => 'Cuci Premium',
                'harga' => 20000,
            ])
            ->assertRedirect(route('owner.jenis-layanan.index'));

        $motor->refresh();

        $this->assertSame('Motor Matic Baru', $motor->nama_jenis);
        $this->assertSame('Cuci Premium', $motor->layanan->nama_layanan);
        $this->assertSame(20000, $motor->layanan->harga);
    }

    public function test_owner_dapat_menonaktifkan_data_master()
    {
        $owner = $this->owner();

        $motor = JenisMotor::create(['nama_jenis' => 'Motor Matic', 'is_active' => true]);
        $motor->layanan()->create([
            'nama_layanan' => 'Cuci Bersih',
            'harga' => 15000,
            'is_active' => true,
        ]);

        $this->actingAs($owner)
            ->patch(route('owner.jenis-layanan.status', $motor))
            ->assertRedirect();

        $motor->refresh();

        $this->assertFalse($motor->is_active);
        $this->assertFalse($motor->layanan->is_active);
    }

    public function test_laporan_hanya_menghitung_transaksi_lunas()
    {
        $owner = $this->owner();
        $kasir = User::factory()->kasir()->create();

        $this->transaksi($kasir);

        $this->transaksi($kasir, [
            'plat_nomor' => 'B 9999 ABC',
            'status' => Transaksi::STATUS_MENUNGGU_PEMBAYARAN,
            'metode_pembayaran' => null,
            'jumlah_bayar' => null,
            'total_bayar' => 15000,
        ]);

        $this->actingAs($owner)
            ->get(route('owner.laporan.index'))
            ->assertOk()
            ->assertSee('B 1234 XYZ')
            ->assertDontSee('B 9999 ABC')
            ->assertSee('Rp 15.000');
    }

    public function test_laporan_dapat_difilter_berdasarkan_tanggal()
    {
        $owner = $this->owner();
        $kasir = User::factory()->kasir()->create();

        $this->transaksi($kasir, [
            'tanggal' => now()->subDay(),
            'plat_nomor' => 'B 1111 AAA',
        ]);

        $this->transaksi($kasir, [
            'plat_nomor' => 'B 2222 BBB',
        ]);

        $this->actingAs($owner)
            ->get(route('owner.laporan.index', ['tanggal' => now()->subDay()->toDateString()]))
            ->assertOk()
            ->assertSee('B 1111 AAA')
            ->assertDontSee('B 2222 BBB');
    }

    public function test_laporan_menampilkan_pesan_jika_tidak_ada_data()
    {
        $owner = $this->owner();

        $this->actingAs($owner)
            ->get(route('owner.laporan.index', ['tanggal' => '2020-01-01']))
            ->assertOk()
            ->assertSee('Tidak ada data transaksi pada tanggal ini');
    }

    public function test_tanggal_laporan_tidak_valid_ditolak()
    {
        $owner = $this->owner();

        $this->actingAs($owner)
            ->get(route('owner.laporan.index', ['tanggal' => 'bukan-tanggal']))
            ->assertSessionHasErrors('tanggal');
    }

    public function test_kasir_tidak_dapat_mengakses_laporan()
    {
        $kasir = User::factory()->kasir()->create();

        $this->actingAs($kasir)
            ->get(route('owner.laporan.index'))
            ->assertForbidden();
    }

    public function test_owner_dapat_menghapus_transaksi_lunas()
    {
        $owner = $this->owner();
        $kasir = User::factory()->kasir()->create();

        $transaksi = $this->transaksi($kasir);
        $tanggal = $transaksi->tanggal->toDateString();

        $this->actingAs($owner)
            ->delete(route('owner.laporan.destroy', $transaksi), ['tanggal' => $tanggal])
            ->assertRedirect(route('owner.laporan.index', ['tanggal' => $tanggal]))
            ->assertSessionHas('success');

        $this->assertSoftDeleted('transaksi', ['id' => $transaksi->id]);
    }

    public function test_kasir_tidak_dapat_menghapus_transaksi()
    {
        $kasir = User::factory()->kasir()->create();
        $transaksi = $this->transaksi($kasir);

        $this->actingAs($kasir)
            ->delete(route('owner.laporan.destroy', $transaksi))
            ->assertForbidden();

        $this->assertNotSoftDeleted('transaksi', ['id' => $transaksi->id]);
    }

    public function test_transaksi_lain_tetap_ada_setelah_penghapusan()
    {
        $owner = $this->owner();
        $kasir = User::factory()->kasir()->create();

        $dihapus = $this->transaksi($kasir, ['plat_nomor' => 'B 1111 AAA']);
        $tersisa = $this->transaksi($kasir, ['plat_nomor' => 'B 2222 BBB']);

        $this->actingAs($owner)->delete(route('owner.laporan.destroy', $dihapus));

        $this->assertSoftDeleted('transaksi', ['id' => $dihapus->id]);
        $this->assertNotSoftDeleted('transaksi', ['id' => $tersisa->id]);
    }

    public function test_laporan_menghitung_ulang_setelah_penghapusan()
    {
        $owner = $this->owner();
        $kasir = User::factory()->kasir()->create();

        $dihapus = $this->transaksi($kasir, [
            'plat_nomor' => 'B 1111 AAA',
            'total_bayar' => 15000,
        ]);

        $this->transaksi($kasir, [
            'plat_nomor' => 'B 2222 BBB',
            'total_bayar' => 25000,
        ]);

        $this->actingAs($owner)->delete(route('owner.laporan.destroy', $dihapus));

        $this->actingAs($owner)
            ->get(route('owner.laporan.index', ['tanggal' => now()->toDateString()]))
            ->assertOk()
            ->assertSee('B 2222 BBB')
            ->assertDontSee('B 1111 AAA')
            ->assertSee('Rp 25.000')
            ->assertDontSee('Rp 40.000');
    }

    public function test_laporan_tanggal_sebelumnya_menghitung_ulang_setelah_penghapusan()
    {
        $owner = $this->owner();
        $kasir = User::factory()->kasir()->create();
        $tanggal = now()->subDay()->startOfDay();

        $dihapus = $this->transaksi($kasir, [
            'tanggal' => $tanggal,
            'plat_nomor' => 'B 3333 CCC',
            'total_bayar' => 15000,
        ]);

        $this->transaksi($kasir, [
            'tanggal' => $tanggal,
            'plat_nomor' => 'B 4444 DDD',
            'total_bayar' => 20000,
        ]);

        $this->actingAs($owner)->delete(route('owner.laporan.destroy', $dihapus), [
            'tanggal' => $tanggal->toDateString(),
        ]);

        $this->actingAs($owner)
            ->get(route('owner.laporan.index', ['tanggal' => $tanggal->toDateString()]))
            ->assertOk()
            ->assertSee('B 4444 DDD')
            ->assertDontSee('B 3333 CCC')
            ->assertSee('Rp 20.000')
            ->assertDontSee('Rp 35.000');
    }

    public function test_transaksi_belum_lunas_tidak_dapat_dihapus()
    {
        $owner = $this->owner();
        $kasir = User::factory()->kasir()->create();

        $transaksi = $this->transaksi($kasir, [
            'status' => Transaksi::STATUS_MENUNGGU_PEMBAYARAN,
            'metode_pembayaran' => null,
            'jumlah_bayar' => null,
        ]);

        $this->actingAs($owner)
            ->delete(route('owner.laporan.destroy', $transaksi))
            ->assertForbidden();

        $this->assertNotSoftDeleted('transaksi', ['id' => $transaksi->id]);
    }

    public function test_nomor_nota_tidak_dipakai_ulang_setelah_penghapusan()
    {
        $owner = $this->owner();
        $kasir = User::factory()->kasir()->create();
        $tanggal = now()->startOfDay();

        $transaksi = $this->transaksi($kasir, [
            'no_nota' => 'NS-' . $tanggal->format('Ymd') . '-0001',
            'tanggal' => $tanggal,
        ]);

        $this->actingAs($owner)->delete(route('owner.laporan.destroy', $transaksi));

        $this->assertSame(
            'NS-' . $tanggal->format('Ymd') . '-0002',
            Transaksi::generateNoNota($tanggal)
        );
    }

    public function test_tamu_tidak_dapat_menghapus_transaksi()
    {
        $kasir = User::factory()->kasir()->create();
        $transaksi = $this->transaksi($kasir);

        $this->delete(route('owner.laporan.destroy', $transaksi))
            ->assertRedirect(route('login'));

        $this->assertNotSoftDeleted('transaksi', ['id' => $transaksi->id]);
    }

    public function test_laporan_menampilkan_tombol_dan_modal_hapus()
    {
        $owner = $this->owner();
        $kasir = User::factory()->kasir()->create();

        $transaksi = $this->transaksi($kasir);

        $this->actingAs($owner)
            ->get(route('owner.laporan.index'))
            ->assertOk()
            ->assertSee('Ya, Hapus Transaksi')
            ->assertSee('id="hapusModal-' . $transaksi->id . '"', false);
    }

    public function test_owner_dapat_mengubah_nama_profil()
    {
        $owner = $this->owner();

        $this->actingAs($owner)
            ->put(route('owner.akun.update'), [
                'nama_lengkap' => 'Novi Fahriza',
            ])
            ->assertRedirect();

        $owner->refresh();

        $this->assertSame('Novi Fahriza', $owner->nama_lengkap);
        $this->assertSame('Novi Fahriza', $owner->name);
    }

    public function test_nama_profil_tidak_boleh_kosong()
    {
        $owner = $this->owner();

        $this->actingAs($owner)
            ->put(route('owner.akun.update'), [
                'nama_lengkap' => '',
            ])
            ->assertSessionHasErrors('nama_lengkap');
    }
}
