<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    /**
     * Menampilkan ringkasan bisnis hari ini.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $transaksiHariIni = Transaksi::lunas()
            ->whereDate('tanggal', today()->toDateString())
            ->get();

        $pendapatanHariIni = $transaksiHariIni->sum('total_bayar');
        $jumlahMotor = $transaksiHariIni->count();
        $totalTunai = $transaksiHariIni
            ->where('metode_pembayaran', Transaksi::METODE_TUNAI)
            ->sum('total_bayar');
        $totalDigital = $transaksiHariIni
            ->where('metode_pembayaran', Transaksi::METODE_DIGITAL)
            ->sum('total_bayar');

        $aktivitas = Transaksi::with(['jenisMotor', 'layanan'])
            ->lunas()
            ->latest('tanggal')
            ->limit(5)
            ->get();

        $antreanAktif = Transaksi::aktif()->count();

        return view('owner.dashboard', compact(
            'pendapatanHariIni',
            'jumlahMotor',
            'totalTunai',
            'totalDigital',
            'aktivitas',
            'antreanAktif'
        ));
    }
}
