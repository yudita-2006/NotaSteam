@extends('layouts.app')

@section('title', 'Nota ' . $transaksi->no_nota)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
        <div>
            <a href="{{ route('kasir.transaksi.lunas', $transaksi) }}" class="small text-decoration-none">&larr; Kembali</a>
            <h1 class="h3 ns-page-title mt-1 mb-0">Nota Digital</h1>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('kasir.transaksi.index') }}" class="btn btn-outline-ns btn-touch">Transaksi Tersimpan</a>
            <button type="button" class="btn btn-ns btn-touch" onclick="window.print()">Cetak Nota</button>
        </div>
    </div>

    <div class="ns-receipt">
        <div class="text-center">
            <p class="fs-5 fw-bold mb-0">NotaSteam</p>
            <p class="small mb-0">Petrol — Cuci Motor</p>
            <p class="small mb-0">Terima kasih telah mencuci di Petrol.</p>
        </div>

        <hr>

        <div class="d-flex justify-content-between gap-2 small">
            <span>No. Nota</span>
            <span class="text-end">{{ $transaksi->no_nota }}</span>
        </div>
        <div class="d-flex justify-content-between gap-2 small">
            <span>Waktu</span>
            <span class="text-end">{{ $transaksi->tanggal->translatedFormat('d/m/Y H:i') }}</span>
        </div>
        <div class="d-flex justify-content-between gap-2 small">
            <span>Kasir</span>
            <span class="text-end">{{ $transaksi->kasir->nama_lengkap }}</span>
        </div>

        <hr>

        <div class="d-flex justify-content-between gap-2 small">
            <span>Jenis Motor</span>
            <span class="text-end">{{ $transaksi->jenisMotor->nama_jenis }}</span>
        </div>
        <div class="d-flex justify-content-between gap-2 small">
            <span>Plat Nomor</span>
            <span class="text-end">{{ $transaksi->plat_nomor }}</span>
        </div>
        <div class="d-flex justify-content-between gap-2 small">
            <span>Layanan</span>
            <span class="text-end">{{ $transaksi->layanan->nama_layanan }}</span>
        </div>

        <hr>

        <div class="d-flex justify-content-between align-items-center gap-2">
            <span class="fw-semibold">Total</span>
            <span class="ns-receipt-total">{{ $transaksi->total_bayar_rupiah }}</span>
        </div>
        <div class="d-flex justify-content-between gap-2 small mt-1">
            <span>Metode</span>
            <span class="text-end">{{ $transaksi->metode_pembayaran_label }}</span>
        </div>
        <div class="d-flex justify-content-between gap-2 small">
            <span>Status</span>
            <span class="fw-bold">LUNAS</span>
        </div>

        <hr>

        <p class="text-center small mb-0">Terima kasih atas kunjungan Anda.</p>
    </div>
@endsection
