@extends('layouts.app')

@section('title', 'Transaksi Lunas')

@section('content')
    <div class="text-center mb-4">
        <span class="ns-success-icon" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" viewBox="0 0 16 16">
                <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
            </svg>
        </span>
        <p class="text-success fw-semibold mb-1 mt-3">Pembayaran Selesai</p>
        <h1 class="h3 ns-page-title mb-1">Transaksi sudah lunas</h1>
        <p class="ns-muted mb-0">Nota sudah dapat ditampilkan atau dicetak.</p>
    </div>

    <div class="card ns-card mx-auto" style="max-width: 620px;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <p class="ns-muted small mb-1">No. Nota</p>
                    <p class="fw-semibold mb-0">{{ $transaksi->no_nota }}</p>
                </div>
                <x-status-badge :status="$transaksi->status" />
            </div>

            <dl class="row gy-2 mb-0">
                <dt class="col-5 ns-muted fw-normal mb-0">Plat nomor</dt>
                <dd class="col-7 fw-semibold mb-0">{{ $transaksi->plat_nomor }}</dd>

                <dt class="col-5 ns-muted fw-normal mb-0">Jenis motor</dt>
                <dd class="col-7 mb-0">{{ $transaksi->jenisMotor->nama_jenis }}</dd>

                <dt class="col-5 ns-muted fw-normal mb-0">Layanan</dt>
                <dd class="col-7 mb-0">{{ $transaksi->layanan->nama_layanan }}</dd>

                <dt class="col-5 ns-muted fw-normal mb-0">Metode pembayaran</dt>
                <dd class="col-7 mb-0">{{ $transaksi->metode_pembayaran_label }}</dd>

                <dt class="col-5 ns-muted fw-normal mb-0">Waktu</dt>
                <dd class="col-7 mb-0">{{ $transaksi->tanggal->translatedFormat('d M Y, H:i') }}</dd>
            </dl>

            <hr>

            <div class="d-flex justify-content-between align-items-center gap-2">
                <span class="fw-semibold">Total pembayaran</span>
                <span class="ns-summary-value">{{ $transaksi->total_bayar_rupiah }}</span>
            </div>

            <div class="d-grid gap-2 d-sm-flex mt-4">
                <a href="{{ route('kasir.transaksi.create') }}" class="btn btn-ns btn-lg btn-touch flex-fill">
                    Transaksi Baru
                </a>
                <a href="{{ route('kasir.transaksi.nota', $transaksi) }}" class="btn btn-outline-ns btn-lg btn-touch flex-fill">
                    Cetak/Lihat Nota
                </a>
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('kasir.dashboard') }}" class="small text-decoration-none">Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
@endsection
