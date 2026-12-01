<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\JenisMotor;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard Kasir.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $transaksiAktif = Transaksi::with(['jenisMotor', 'layanan'])
            ->aktif()
            ->orderBy('tanggal')
            ->get();

        $transaksiTerbaru = Transaksi::with(['jenisMotor', 'layanan'])
            ->latest('tanggal')
            ->limit(5)
            ->get();

        $jenisMotor = JenisMotor::aktif()
            ->whereHas('layanan', function ($query) {
                $query->aktif();
            })
            ->with(['layanan' => function ($query) {
                $query->aktif();
            }])
            ->orderBy('nama_jenis')
            ->get();

        return view('kasir.dashboard', compact('transaksiAktif', 'transaksiTerbaru', 'jenisMotor'));
    }
}
