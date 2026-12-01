@extends('layouts.app')

@section('title', 'Dashboard Owner')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="ns-muted small mb-1">Panel Pemilik</p>
            <h1 class="h3 ns-page-title mb-1">Ringkasan Bisnis</h1>
            <p class="ns-muted mb-0">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
        <a href="{{ route('owner.laporan.index') }}" class="btn btn-ns btn-touch">Lihat Laporan Hari Ini</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <x-summary-card title="Pendapatan Hari Ini"
                :value="\App\Support\Rupiah::format($pendapatanHariIni)"
                hint="Transaksi lunas hari ini" />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-summary-card title="Motor Tercuci"
                :value="$jumlahMotor . ' kendaraan'"
                hint="Berdasarkan transaksi lunas" />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-summary-card title="Pembayaran Tunai"
                :value="\App\Support\Rupiah::format($totalTunai)"
                hint="Total tunai hari ini" />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-summary-card title="Pembayaran Digital"
                :value="\App\Support\Rupiah::format($totalDigital)"
                hint="Total transfer/digital hari ini" />
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-7">
            <div class="card ns-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                        <h2 class="ns-section-title mb-0">Aktivitas Terbaru</h2>
                        <a href="{{ route('owner.laporan.index') }}" class="small text-decoration-none">Lihat semua</a>
                    </div>

                    @if ($aktivitas->isEmpty())
                        <x-empty-state title="Belum ada aktivitas"
                            message="Transaksi lunas terbaru akan tampil di sini." />
                    @else
                        <div class="list-group list-group-flush">
                            @foreach ($aktivitas as $item)
                                <div class="list-group-item px-0 py-3">
                                    <div class="d-flex justify-content-between gap-3">
                                        <div>
                                            <p class="fw-semibold mb-0">
                                                {{ $item->plat_nomor }} — {{ $item->jenisMotor->nama_jenis }}
                                            </p>
                                            <p class="small ns-muted mb-0">
                                                {{ $item->layanan->nama_layanan }} ·
                                                {{ $item->tanggal->translatedFormat('d M Y, H:i') }}
                                            </p>
                                        </div>
                                        <div class="text-end">
                                            <p class="fw-semibold mb-1">{{ $item->total_bayar_rupiah }}</p>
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

        <div class="col-12 col-lg-5">
            <div class="card ns-card h-100">
                <div class="card-body p-4">
                    <h2 class="ns-section-title mb-2">Kesiapan Closing</h2>

                    @if ($antreanAktif === 0)
                        <p class="text-success fw-semibold mb-1">Semua transaksi selesai</p>
                        <p class="ns-muted small">Tidak ada transaksi aktif yang menunggu pembayaran.</p>
                    @else
                        <p class="text-warning-emphasis fw-semibold mb-1">
                            Masih ada {{ $antreanAktif }} transaksi aktif
                        </p>
                        <p class="ns-muted small">
                            Selesaikan pembayaran atau verifikasi sebelum melakukan closing.
                        </p>
                    @endif

                    <a href="{{ route('owner.laporan.index') }}"
                       class="btn btn-outline-ns btn-touch w-100 mt-2">Buka Laporan Pendapatan</a>
                </div>
            </div>
        </div>
    </div>
@endsection
