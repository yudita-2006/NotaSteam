<?php

namespace Tests\Feature;

use App\Models\JenisMotor;
use App\Models\Layanan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QaTest extends TestCase
{
    use RefreshDatabase;

    private function owner(): User
    {
        return User::factory()->owner()->create();
    }

    private function kasir(): User
    {
        return User::factory()->kasir()->create();
    }

    private function master(array $atribut = []): array
    {
        $motor = JenisMotor::firstOrCreate(
            ['nama_jenis' => $atribut['nama_jenis'] ?? 'Matic Kecil'],
            [
                'deskripsi' => 'Matic 110-125cc',
                'is_active' => $atribut['is_active'] ?? true,
            ]
        );

        $layanan = Layanan::firstOrCreate(
            ['jenis_motor_id' => $motor->id],
            [
                'nama_layanan' => 'Cuci Bersih',
                'harga' => $atribut['harga'] ?? 15000,
                'is_active' => $atribut['is_active'] ?? true,
            ]
        );

        return [$motor, $layanan];
    }

    private function transaksi(User $kasir, array $atribut = []): Transaksi
    {
        [$motor, $layanan] = $this->master();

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

    public function test_input_plat_nomor_array_ditolak_tanpa_error_server()
    {
        $kasir = $this->kasir();
        [$motor] = $this->master();

        $this->actingAs($kasir)
            ->from(route('kasir.transaksi.create'))
            ->post(route('kasir.transaksi.store'), [
                'jenis_motor_id' => $motor->id,
                'plat_nomor' => ['B 1234 XYZ'],
            ])
            ->assertRedirect(route('kasir.transaksi.create'))
            ->assertSessionHasErrors('plat_nomor');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_layanan_gratis_dapat_dibayar_tunai()
    {
        $kasir = $this->kasir();
        [$motor] = $this->master(['nama_jenis' => 'Matic Kecil', 'harga' => 0]);

        $this->actingAs($kasir)->post(route('kasir.transaksi.store'), [
            'jenis_motor_id' => $motor->id,
            'plat_nomor' => 'B 5555 FREE',
        ]);

        $transaksi = Transaksi::first();

        $this->assertSame(0, $transaksi->total_bayar);

        $this->actingAs($kasir)
            ->post(route('kasir.transaksi.bayar-tunai', $transaksi), [
                'jumlah_bayar' => 0,
            ])
            ->assertRedirect(route('kasir.transaksi.lunas', $transaksi));

        $transaksi->refresh();

        $this->assertSame(Transaksi::STATUS_LUNAS, $transaksi->status);
        $this->assertSame(0, $transaksi->jumlah_bayar);
        $this->assertSame(0, $transaksi->kembalian);
    }

    public function test_nominal_pembayaran_melebihi_kapasitas_kolom_ditolak()
    {
        $kasir = $this->kasir();
        [$motor] = $this->master();

        $this->actingAs($kasir)->post(route('kasir.transaksi.store'), [
            'jenis_motor_id' => $motor->id,
            'plat_nomor' => 'B 9999 BIG',
        ]);

        $transaksi = Transaksi::first();

        $this->actingAs($kasir)
            ->from(route('kasir.transaksi.pembayaran', $transaksi))
            ->post(route('kasir.transaksi.bayar-tunai', $transaksi), [
                'jumlah_bayar' => 4294967296,
            ])
            ->assertSessionHasErrors('jumlah_bayar');

        $this->assertSame(Transaksi::STATUS_MENUNGGU_PEMBAYARAN, $transaksi->fresh()->status);
    }

    public function test_jenis_motor_nonaktif_tidak_dapat_digunakan_untuk_transaksi_baru()
    {
        $kasir = $this->kasir();
        [$motor] = $this->master();
        $motor->update(['is_active' => false]);

        $this->actingAs($kasir)
            ->post(route('kasir.transaksi.store'), [
                'jenis_motor_id' => $motor->id,
                'plat_nomor' => 'B 1111 OFF',
            ])
            ->assertSessionHasErrors('jenis_motor_id');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_layout_memakai_url_aset_yang_menghormati_subdirektori()
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(asset('css/app.css'), false)
            ->assertSee(asset('js/app.js'), false);
    }

    public function test_nomor_nota_tetap_berurutan_setelah_9999()
    {
        $kasir = $this->kasir();
        [$motor, $layanan] = $this->master();
        $tanggal = now()->startOfDay();
        $prefix = 'NS-' . $tanggal->format('Ymd') . '-';

        foreach ([9999, 10000] as $sequence) {
            Transaksi::create([
                'no_nota' => $prefix . $sequence,
                'tanggal' => $tanggal,
                'plat_nomor' => 'B ' . $sequence . ' QA',
                'jenis_motor_id' => $motor->id,
                'layanan_id' => $layanan->id,
                'metode_pembayaran' => Transaksi::METODE_TUNAI,
                'status' => Transaksi::STATUS_LUNAS,
                'total_bayar' => 15000,
                'jumlah_bayar' => 15000,
                'user_id' => $kasir->id,
            ]);
        }

        $this->assertSame($prefix . '10001', Transaksi::generateNoNota($tanggal));
    }

    public function test_pencarian_plat_nomor_tanpa_spasi_tetap_menemukan_transaksi()
    {
        $kasir = $this->kasir();
        $this->transaksi($kasir);

        $this->actingAs($kasir)
            ->get(route('kasir.transaksi.index', ['q' => 'b1234xyz']))
            ->assertOk()
            ->assertSee('B 1234 XYZ');
    }

    public function test_pencarian_tidak_menampilkan_transaksi_terhapus()
    {
        $kasir = $this->kasir();
        $transaksi = $this->transaksi($kasir);

        $transaksi->delete();

        $this->actingAs($kasir)
            ->get(route('kasir.transaksi.index', ['q' => '1234']))
            ->assertOk()
            ->assertDontSee('B 1234 XYZ')
            ->assertSee('Transaksi tidak ditemukan');
    }

    public function test_rekap_laporan_dihitung_ulang_setelah_menghapus_transaksi_digital()
    {
        $owner = $this->owner();
        $kasir = $this->kasir();

        $this->transaksi($kasir, [
            'plat_nomor' => 'B 1111 AAA',
            'total_bayar' => 15000,
            'jumlah_bayar' => 15000,
        ]);

        $digital = $this->transaksi($kasir, [
            'plat_nomor' => 'B 2222 BBB',
            'metode_pembayaran' => Transaksi::METODE_DIGITAL,
            'total_bayar' => 25000,
            'jumlah_bayar' => 25000,
        ]);

        $this->actingAs($owner)->delete(route('owner.laporan.destroy', $digital));

        $this->actingAs($owner)
            ->get(route('owner.laporan.index'))
            ->assertOk()
            ->assertViewHas('totalPendapatan', 15000)
            ->assertViewHas('totalTunai', 15000)
            ->assertViewHas('totalDigital', 0)
            ->assertViewHas('jumlahKendaraan', 1)
            ->assertDontSee('B 2222 BBB');
    }

    public function test_dashboard_owner_dan_daftar_kasir_mengecualikan_data_terhapus()
    {
        $owner = $this->owner();
        $kasir = $this->kasir();
        $transaksi = $this->transaksi($kasir);

        $transaksi->delete();

        $this->actingAs($owner)
            ->get(route('owner.dashboard'))
            ->assertOk()
            ->assertViewHas('pendapatanHariIni', 0)
            ->assertViewHas('jumlahMotor', 0)
            ->assertDontSee('B 1234 XYZ');

        $this->actingAs($kasir)
            ->get(route('kasir.transaksi.index'))
            ->assertOk()
            ->assertDontSee('B 1234 XYZ');
    }

    public function test_owner_tidak_dapat_menghapus_transaksi_yang_sudah_dihapus()
    {
        $owner = $this->owner();
        $transaksi = $this->transaksi($this->kasir());

        $transaksi->delete();

        $this->actingAs($owner)
            ->delete(route('owner.laporan.destroy', $transaksi))
            ->assertNotFound();
    }

    public function test_tanggal_tidak_valid_saat_menghapus_tidak_menghapus_transaksi()
    {
        $owner = $this->owner();
        $transaksi = $this->transaksi($this->kasir());

        $this->actingAs($owner)
            ->delete(route('owner.laporan.destroy', $transaksi), [
                'tanggal' => 'bukan-tanggal',
            ])
            ->assertSessionHasErrors('tanggal');

        $this->assertNotSoftDeleted('transaksi', ['id' => $transaksi->id]);
    }

    public function test_modal_konfirmasi_menampilkan_detail_transaksi()
    {
        $owner = $this->owner();
        $transaksi = $this->transaksi($this->kasir(), [
            'plat_nomor' => 'B 7777 QA',
            'total_bayar' => 17500,
        ]);

        $this->actingAs($owner)
            ->get(route('owner.laporan.index'))
            ->assertOk()
            ->assertSee('Ya, Hapus Transaksi')
            ->assertSee($transaksi->no_nota)
            ->assertSee('B 7777 QA')
            ->assertSee('Cuci Bersih')
            ->assertSee('Rp 17.500')
            ->assertSee('aria-label="Hapus transaksi ' . $transaksi->no_nota . '"', false);
    }

    public function test_transaksi_aktif_tetap_dapat_dibayar_setelah_master_dinonaktifkan()
    {
        $owner = $this->owner();
        $kasir = $this->kasir();
        [$motor] = $this->master();

        $transaksi = $this->transaksi($kasir, [
            'status' => Transaksi::STATUS_MENUNGGU_PEMBAYARAN,
            'metode_pembayaran' => null,
            'jumlah_bayar' => null,
        ]);

        $this->actingAs($owner)
            ->patch(route('owner.jenis-layanan.status', $motor))
            ->assertRedirect();

        $this->actingAs($kasir)
            ->get(route('kasir.transaksi.pembayaran', $transaksi))
            ->assertOk();

        $this->actingAs($kasir)
            ->post(route('kasir.transaksi.bayar-tunai', $transaksi), [
                'jumlah_bayar' => 15000,
            ])
            ->assertRedirect(route('kasir.transaksi.lunas', $transaksi));

        $this->assertSame(Transaksi::STATUS_LUNAS, $transaksi->fresh()->status);
    }

    public function test_jenis_motor_nonaktif_tidak_muncul_di_form_transaksi()
    {
        $kasir = $this->kasir();
        [$aktif] = $this->master();
        [$nonaktif] = $this->master([
            'nama_jenis' => 'Matic Besar',
            'is_active' => false,
        ]);

        $this->actingAs($kasir)
            ->get(route('kasir.transaksi.create'))
            ->assertOk()
            ->assertSee($aktif->nama_jenis)
            ->assertDontSee($nonaktif->nama_jenis);
    }

    public function test_nama_owner_di_escape_saat_ditampilkan()
    {
        $owner = $this->owner();
        $nama = '<script>alert(1)</script>';

        $this->actingAs($owner)
            ->put(route('owner.akun.update'), ['nama_lengkap' => $nama])
            ->assertRedirect();

        $this->actingAs($owner)
            ->get(route('owner.dashboard'))
            ->assertOk()
            ->assertDontSee($nama, false)
            ->assertSee(e($nama), false);
    }

    public function test_pembayaran_tunai_tepat_total_tanpa_kembalian()
    {
        $kasir = $this->kasir();
        [$motor] = $this->master();

        $this->actingAs($kasir)->post(route('kasir.transaksi.store'), [
            'jenis_motor_id' => $motor->id,
            'plat_nomor' => 'B 8888 TEPAT',
        ]);

        $transaksi = Transaksi::first();

        $this->actingAs($kasir)
            ->post(route('kasir.transaksi.bayar-tunai', $transaksi), [
                'jumlah_bayar' => 15000,
            ])
            ->assertRedirect(route('kasir.transaksi.lunas', $transaksi));

        $transaksi->refresh();

        $this->assertSame(Transaksi::STATUS_LUNAS, $transaksi->status);
        $this->assertSame(0, $transaksi->kembalian);
    }
}
