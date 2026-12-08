@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="ns-muted small mb-1">Panel Kasir</p>
            <h1 class="h3 ns-page-title mb-1">Halo, {{ auth()->user()->nama_lengkap }}!</h1>
            <p class="ns-muted mb-0">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
        <a href="{{ route('kasir.transaksi.create') }}" class="btn btn-ns btn-lg btn-touch">Transaksi Baru</a>
    </div>

    @if ($transaksiAktif->isNotEmpty())
        <div class="card ns-card mb-4">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h2 class="ns-section-title mb-0">Antrean Aktif</h2>
                    <span class="badge text-bg-warning">{{ $transaksiAktif->count() }} transaksi</span>
                </div>

                <div class="list-group list-group-flush">
                    @foreach ($transaksiAktif as $item)
                        <div class="list-group-item px-0 py-3">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <p class="fw-semibold mb-0">
                                        {{ $item->plat_nomor }}
                                        <span class="ns-muted fw-normal">— {{ $item->jenisMotor->nama_jenis }}</span>
                                    </p>
                                    <p class="small ns-muted mb-0">
                                        {{ $item->no_nota }} · {{ $item->tanggal->translatedFormat('H:i') }}
                                    </p>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <x-status-badge :status="$item->status" />
                                    <a href="{{ route('kasir.transaksi.pembayaran', $item) }}"
                                       class="btn btn-ns btn-sm btn-touch"
                                       aria-label="Lanjutkan pembayaran {{ $item->no_nota }}">Lanjutkan</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-12 col-lg-7">
            <div class="card ns-card h-100">
                <div class="card-body p-4">
                    <h2 class="ns-section-title mb-1">Pilih Jenis Motor</h2>
                    <p class="ns-muted small mb-3">Pilih motor untuk langsung membuka form transaksi.</p>

                    @if ($jenisMotor->isEmpty())
                        <x-empty-state title="Belum ada jenis motor aktif"
                            message="Hubungi Owner untuk menambahkan jenis motor dan layanan." />
                    @else
                        <div class="row g-2">
                            @foreach ($jenisMotor as $motor)
                                <div class="col-12 col-sm-6">
                                    <a href="{{ route('kasir.transaksi.create', ['jenis_motor' => $motor->id]) }}"
                                       class="ns-option d-block h-100 text-decoration-none">
                                        <span class="d-flex justify-content-between align-items-start gap-2">
                                            <span>
                                                <span class="ns-option-title d-block">{{ $motor->nama_jenis }}</span>
                                                <span class="small ns-muted">{{ $motor->layanan->nama_layanan }}</span>
                                            </span>
                                            <span class="fw-semibold text-nowrap">{{ $motor->layanan->harga_rupiah }}</span>
                                        </span>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card ns-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                        <h2 class="ns-section-title mb-0">Transaksi Terbaru</h2>
                        <a href="{{ route('kasir.transaksi.index') }}" class="small text-decoration-none">Lihat semua</a>
                    </div>

                    @if ($transaksiTerbaru->isEmpty())
                        <x-empty-state title="Belum ada transaksi"
                            message="Transaksi yang disimpan akan muncul di sini." />
                    @else
                        <div class="list-group list-group-flush">
                            @foreach ($transaksiTerbaru as $item)
                                <div class="list-group-item px-0 py-3">
                                    <div class="d-flex justify-content-between gap-2">
                                        <div>
                                            <p class="fw-semibold mb-0">{{ $item->plat_nomor }}</p>
                                            <p class="small ns-muted mb-0">
                                                {{ $item->tanggal->translatedFormat('d/m H:i') }}
                                            </p>
                                        </div>
                                        <div class="text-end">
                                            <p class="small fw-semibold mb-1">{{ $item->total_bayar_rupiah }}</p>
                                            <x-status-badge :status="$item->status" />
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
