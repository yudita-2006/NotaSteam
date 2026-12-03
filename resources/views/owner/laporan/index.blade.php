@extends('layouts.app')

@section('title', 'Laporan Pendapatan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
        <div>
            <p class="ns-muted small mb-1">Panel Pemilik</p>
            <h1 class="h3 ns-page-title mb-1">Laporan Pendapatan</h1>
            <p class="ns-muted mb-0">{{ $tanggalCarbon->translatedFormat('l, d F Y') }}</p>
        </div>
    </div>

    <div class="card ns-card mb-4 no-print">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('owner.laporan.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-sm-6 col-lg-4">
                    <label for="tanggal" class="form-label">Tanggal laporan</label>
                    <input type="date"
                           class="form-control form-control-lg @error('tanggal') is-invalid @enderror"
                           id="tanggal"
                           name="tanggal"
                           value="{{ $tanggal }}"
                           required>
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 col-sm-6 col-lg-5">
                    <div class="d-flex gap-2">
                        <button class="btn btn-ns btn-lg btn-touch flex-fill" type="submit">Tampilkan</button>
                        <button class="btn btn-outline-ns btn-lg btn-touch flex-fill" type="button"
                                onclick="window.print()">Cetak Laporan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="d-none d-print-block mb-3">
        <h2 class="h5 mb-1">Laporan Pendapatan NotaSteam</h2>
        <p class="mb-0">Tanggal: {{ $tanggalCarbon->translatedFormat('d F Y') }}</p>
        <p class="small">Dicetak: {{ now()->translatedFormat('d F Y H:i') }}</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <x-summary-card title="Total Pendapatan"
                :value="\App\Support\Rupiah::format($totalPendapatan)" />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-summary-card title="Jumlah Kendaraan"
                :value="$jumlahKendaraan . ' kendaraan'" />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-summary-card title="Pembayaran Tunai"
                :value="\App\Support\Rupiah::format($totalTunai)" />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-summary-card title="Pembayaran Digital"
                :value="\App\Support\Rupiah::format($totalDigital)" />
        </div>
    </div>

    <div class="card ns-card">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="ns-section-title mb-0">Daftar Transaksi Lunas</h2>
                <span class="badge text-bg-light border">{{ $jumlahKendaraan }} kendaraan</span>
            </div>

            @if ($transaksi->isEmpty())
                <x-empty-state title="Tidak ada data transaksi pada tanggal ini"
                    message="Pilih tanggal lain untuk melihat laporan periode sebelumnya." />
            @else
                <div class="table-responsive">
                    <table class="table ns-table mb-0">
                        <thead>
                            <tr>
                                <th scope="col">No. Nota</th>
                                <th scope="col">Waktu</th>
                                <th scope="col">Kendaraan</th>
                                <th scope="col">Layanan</th>
                                <th scope="col">Metode</th>
                                <th scope="col" class="text-end">Total</th>
                                <th scope="col" class="text-end no-print">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transaksi as $item)
                                <tr>
                                    <td class="text-nowrap">{{ $item->no_nota }}</td>
                                    <td class="text-nowrap">{{ $item->tanggal->translatedFormat('H:i') }}</td>
                                    <td>
                                        <span class="fw-semibold d-block">{{ $item->plat_nomor }}</span>
                                        <span class="small ns-muted">{{ $item->jenisMotor->nama_jenis }}</span>
                                    </td>
                                    <td>{{ $item->layanan->nama_layanan }}</td>
                                    <td>{{ $item->metode_pembayaran_label }}</td>
                                    <td class="text-end text-nowrap">{{ $item->total_bayar_rupiah }}</td>
                                    <td class="text-end text-nowrap no-print">
                                        <button type="button"
                                                class="btn btn-outline-danger btn-sm btn-touch"
                                                data-bs-toggle="modal"
                                                data-bs-target="#hapusModal-{{ $item->id }}">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5" class="text-end">Total Pendapatan</th>
                                <th class="text-end text-nowrap">{{ \App\Support\Rupiah::format($totalPendapatan) }}</th>
                                <th class="no-print"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @foreach ($transaksi as $item)
                    <div class="modal fade" id="hapusModal-{{ $item->id }}" tabindex="-1"
                         aria-labelledby="hapusModalLabel-{{ $item->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h2 class="modal-title fs-5" id="hapusModalLabel-{{ $item->id }}">
                                        Hapus Transaksi
                                    </h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="mb-3">Transaksi berikut akan dihapus dari laporan:</p>
                                    <dl class="row small mb-3">
                                        <dt class="col-5 ns-muted fw-normal">No. Nota</dt>
                                        <dd class="col-7 fw-semibold">{{ $item->no_nota }}</dd>
                                        <dt class="col-5 ns-muted fw-normal">Kendaraan</dt>
                                        <dd class="col-7 fw-semibold">
                                            {{ $item->plat_nomor }} — {{ $item->jenisMotor->nama_jenis }}
                                        </dd>
                                        <dt class="col-5 ns-muted fw-normal">Layanan</dt>
                                        <dd class="col-7">{{ $item->layanan->nama_layanan }}</dd>
                                        <dt class="col-5 ns-muted fw-normal">Total</dt>
                                        <dd class="col-7 fw-semibold">{{ $item->total_bayar_rupiah }}</dd>
                                    </dl>
                                    <div class="alert alert-warning mb-0" role="alert">
                                        Transaksi akan dihapus dari laporan dan tidak dapat dikembalikan
                                        melalui aplikasi.
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                        Batal
                                    </button>
                                    <form method="POST" action="{{ route('owner.laporan.destroy', $item) }}">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                                        <button type="submit" class="btn btn-danger">
                                            Ya, Hapus Transaksi
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
@endsection
