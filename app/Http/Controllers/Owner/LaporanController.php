<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LaporanController extends Controller
{
    /**
     * Menampilkan laporan pendapatan harian berdasarkan tanggal.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
        ], [
            'tanggal.date_format' => 'Format tanggal laporan tidak valid.',
        ]);

        $tanggal = $validated['tanggal'] ?? today()->toDateString();

        $transaksi = Transaksi::with(['jenisMotor', 'layanan', 'kasir'])
            ->lunas()
            ->whereDate('tanggal', $tanggal)
            ->orderBy('tanggal')
            ->get();

        $totalPendapatan = $transaksi->sum('total_bayar');
        $jumlahKendaraan = $transaksi->count();
        $totalTunai = $transaksi
            ->where('metode_pembayaran', Transaksi::METODE_TUNAI)
            ->sum('total_bayar');
        $totalDigital = $transaksi
            ->where('metode_pembayaran', Transaksi::METODE_DIGITAL)
            ->sum('total_bayar');

        $tanggalCarbon = Carbon::parse($tanggal);

        return view('owner.laporan.index', compact(
            'transaksi',
            'tanggal',
            'tanggalCarbon',
            'totalPendapatan',
            'jumlahKendaraan',
            'totalTunai',
            'totalDigital'
        ));
    }

    /**
     * Menghapus transaksi lunas dari laporan (soft delete).
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
        ], [
            'tanggal.date_format' => 'Format tanggal laporan tidak valid.',
        ]);

        abort_unless(
            $transaksi->isLunas(),
            403,
            'Hanya transaksi lunas yang dapat dihapus.'
        );

        $noNota = $transaksi->no_nota;
        $tanggal = $validated['tanggal'] ?? $transaksi->tanggal->toDateString();

        $transaksi->delete();

        return redirect()
            ->route('owner.laporan.index', ['tanggal' => $tanggal])
            ->with('success', "Transaksi {$noNota} berhasil dihapus dari laporan.");
    }
}
