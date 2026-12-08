<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Http\Requests\Kasir\BayarTunaiRequest;
use App\Http\Requests\Kasir\StoreTransaksiRequest;
use App\Models\JenisMotor;
use App\Models\Transaksi;
use App\Support\PlatNomor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiController extends Controller
{
    /**
     * Daftar transaksi tersimpan.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:50'],
        ], [
            'q.max' => 'Kata kunci pencarian terlalu panjang.',
        ]);

        $kataKunci = trim($validated['q'] ?? '');
        $kataKunciPlat = PlatNomor::normalize($kataKunci);

        $transaksi = Transaksi::with(['jenisMotor', 'layanan'])
            ->when($kataKunci !== '', function ($query) use ($kataKunci, $kataKunciPlat) {
                $query->where(function ($subQuery) use ($kataKunci, $kataKunciPlat) {
                    $subQuery->where('plat_nomor', 'like', '%' . $kataKunci . '%')
                        ->orWhere('no_nota', 'like', '%' . $kataKunci . '%');

                    if ($kataKunciPlat !== $kataKunci) {
                        $subQuery->orWhere('plat_nomor', 'like', '%' . $kataKunciPlat . '%');
                    }
                });
            })
            ->latest('tanggal')
            ->paginate(10)
            ->withQueryString();

        $total = Transaksi::count();

        return view('kasir.transaksi.index', compact('transaksi', 'total', 'kataKunci'));
    }

    /**
     * Form transaksi baru (Transaksi 1).
     *
     * @return \Illuminate\View\View
     */
    public function create(Request $request)
    {
        $jenisMotor = JenisMotor::aktif()
            ->whereHas('layanan', function ($query) {
                $query->aktif();
            })
            ->with(['layanan' => function ($query) {
                $query->aktif();
            }])
            ->orderBy('nama_jenis')
            ->get();

        $selectedId = $request->integer('jenis_motor');

        return view('kasir.transaksi.create', compact('jenisMotor', 'selectedId'));
    }

    /**
     * Menyimpan transaksi baru dengan status menunggu pembayaran.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreTransaksiRequest $request)
    {
        $data = $request->validated();
        $platNomor = PlatNomor::normalize($data['plat_nomor']);

        $transaksi = DB::transaction(function () use ($data, $platNomor) {
            $jenisMotor = JenisMotor::aktif()
                ->with(['layanan' => function ($query) {
                    $query->aktif();
                }])
                ->find($data['jenis_motor_id']);

            if (! $jenisMotor || ! $jenisMotor->layanan) {
                throw ValidationException::withMessages([
                    'jenis_motor_id' => 'Layanan untuk jenis motor ini tidak tersedia atau sudah tidak aktif.',
                ]);
            }

            $duplikat = Transaksi::aktif()
                ->where('plat_nomor', $platNomor)
                ->lockForUpdate()
                ->first();

            if ($duplikat) {
                throw ValidationException::withMessages([
                    'plat_nomor' => 'Plat nomor ini masih memiliki transaksi aktif yang belum lunas.',
                ]);
            }

            return Transaksi::create([
                'no_nota' => Transaksi::generateNoNota(),
                'tanggal' => now(),
                'plat_nomor' => $platNomor,
                'jenis_motor_id' => $jenisMotor->id,
                'layanan_id' => $jenisMotor->layanan->id,
                'status' => Transaksi::STATUS_MENUNGGU_PEMBAYARAN,
                'total_bayar' => $jenisMotor->layanan->harga,
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()
            ->route('kasir.transaksi.pembayaran', $transaksi)
            ->with('success', 'Transaksi berhasil disimpan. Lanjutkan ke pembayaran.');
    }

    /**
     * Halaman pembayaran (Transaksi 2).
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function pembayaran(Transaksi $transaksi)
    {
        if ($transaksi->isLunas()) {
            return redirect()->route('kasir.transaksi.lunas', $transaksi);
        }

        $transaksi->load(['jenisMotor', 'layanan', 'kasir']);
        $antrean = Transaksi::aktif()->count();

        return view('kasir.transaksi.pembayaran', compact('transaksi', 'antrean'));
    }

    /**
     * Memproses pembayaran tunai.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function bayarTunai(BayarTunaiRequest $request, Transaksi $transaksi)
    {
        if ($transaksi->isLunas()) {
            return redirect()->route('kasir.transaksi.lunas', $transaksi);
        }

        if ($transaksi->isMenungguVerifikasi()) {
            return back()->with('error', 'Transaksi ini sudah memilih pembayaran digital. Selesaikan verifikasi atau muat ulang halaman pembayaran.');
        }

        $transaksi->update([
            'metode_pembayaran' => Transaksi::METODE_TUNAI,
            'jumlah_bayar' => (int) $request->input('jumlah_bayar'),
            'status' => Transaksi::STATUS_LUNAS,
            'verified_at' => now(),
            'verified_by' => auth()->id(),
        ]);

        return redirect()
            ->route('kasir.transaksi.lunas', $transaksi)
            ->with('success', 'Pembayaran tunai berhasil dicatat.');
    }

    /**
     * Menandai transaksi digital menunggu verifikasi manual.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function pilihDigital(Transaksi $transaksi)
    {
        if ($transaksi->isLunas()) {
            return redirect()->route('kasir.transaksi.lunas', $transaksi);
        }

        if ($transaksi->isMenungguVerifikasi()) {
            return back()->with('info', 'Pembayaran digital sudah menunggu verifikasi manual oleh Kasir.');
        }

        if (! $transaksi->isAktif()) {
            return back()->with('error', 'Status transaksi tidak dapat diubah ke pembayaran digital.');
        }

        $transaksi->update([
            'metode_pembayaran' => Transaksi::METODE_DIGITAL,
            'jumlah_bayar' => $transaksi->total_bayar,
            'status' => Transaksi::STATUS_MENUNGGU_VERIFIKASI,
            'verified_at' => null,
            'verified_by' => null,
        ]);

        return back()->with('info', 'Pembayaran digital menunggu verifikasi manual oleh Kasir.');
    }

    /**
     * Verifikasi manual pembayaran digital.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function verifikasi(Transaksi $transaksi)
    {
        if ($transaksi->isLunas()) {
            return redirect()->route('kasir.transaksi.lunas', $transaksi);
        }

        if (! $transaksi->isMenungguVerifikasi()) {
            return back()->with('error', 'Pilih metode Transfer/Digital terlebih dahulu sebelum verifikasi.');
        }

        $transaksi->update([
            'status' => Transaksi::STATUS_LUNAS,
            'verified_at' => now(),
            'verified_by' => auth()->id(),
        ]);

        return redirect()
            ->route('kasir.transaksi.lunas', $transaksi)
            ->with('success', 'Pembayaran digital berhasil diverifikasi.');
    }

    /**
     * Halaman konfirmasi transaksi lunas (Transaksi 3).
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function lunas(Transaksi $transaksi)
    {
        if (! $transaksi->isLunas()) {
            return redirect()
                ->route('kasir.transaksi.pembayaran', $transaksi)
                ->with('error', 'Transaksi belum lunas.');
        }

        $transaksi->load(['jenisMotor', 'layanan', 'kasir']);

        return view('kasir.transaksi.lunas', compact('transaksi'));
    }

    /**
     * Menampilkan nota digital untuk transaksi lunas.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function nota(Transaksi $transaksi)
    {
        if (! $transaksi->isLunas()) {
            return redirect()
                ->route('kasir.transaksi.pembayaran', $transaksi)
                ->with('error', 'Nota hanya tersedia untuk transaksi yang sudah lunas.');
        }

        $transaksi->load(['jenisMotor', 'layanan', 'kasir']);

        return view('kasir.transaksi.nota', compact('transaksi'));
    }
}
