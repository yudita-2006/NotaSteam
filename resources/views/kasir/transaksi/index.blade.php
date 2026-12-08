@extends('layouts.app')

@section('title', 'Transaksi Tersimpan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <a href="{{ route('kasir.dashboard') }}" class="small text-decoration-none">&larr; Kembali ke Dashboard</a>
            <h1 class="h3 ns-page-title mt-1 mb-0">Transaksi Tersimpan</h1>
            <p class="ns-muted mb-0">{{ $total }} transaksi tercatat</p>
        </div>
        <a href="{{ route('kasir.transaksi.create') }}" class="btn btn-ns btn-touch">Transaksi Baru</a>
    </div>

    <div class="card ns-card mb-3">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('kasir.transaksi.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-8">
                    <label for="q" class="form-label">Cari transaksi</label>
                    <input type="search"
                           class="form-control form-control-lg @error('q') is-invalid @enderror"
                           id="q"
                           name="q"
                           value="{{ $kataKunci }}"
                           placeholder="Plat nomor atau nomor nota"
                           maxlength="50">
                    @error('q')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 col-md-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-ns btn-lg btn-touch flex-fill">Cari</button>
                        @if ($kataKunci !== '')
                            <a href="{{ route('kasir.transaksi.index') }}"
                               class="btn btn-outline-ns btn-lg btn-touch flex-fill">Reset</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card ns-card">
        <div class="card-body p-0">
            @if ($transaksi->isEmpty())
                @if ($kataKunci !== '')
                    <x-empty-state title="Transaksi tidak ditemukan"
                        message="Tidak ada transaksi yang cocok dengan kata kunci “{{ $kataKunci }}”.">
                        <a href="{{ route('kasir.transaksi.index') }}" class="btn btn-outline-ns btn-touch mt-3">
                            Tampilkan Semua
                        </a>
                    </x-empty-state>
                @else
                    <x-empty-state title="Belum ada transaksi"
                        message="Transaksi yang disimpan akan muncul di halaman ini." />
                @endif
            @else
                <div class="table-responsive">
                    <table class="table ns-table mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Kendaraan</th>
                                <th scope="col">Layanan</th>
                                <th scope="col">Waktu</th>
                                <th scope="col" class="text-end">Total</th>
                                <th scope="col">Metode</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transaksi as $item)
                                <tr>
                                    <td>
                                        <span class="fw-semibold d-block">{{ $item->plat_nomor }}</span>
                                        <span class="small ns-muted">{{ $item->no_nota }}</span>
                                    </td>
                                    <td>
                                        <span class="d-block">{{ $item->jenisMotor->nama_jenis }}</span>
                                        <span class="small ns-muted">{{ $item->layanan->nama_layanan }}</span>
                                    </td>
                                    <td class="text-nowrap">{{ $item->tanggal->translatedFormat('d/m/Y H:i') }}</td>
                                    <td class="text-end text-nowrap">{{ $item->total_bayar_rupiah }}</td>
                                    <td>{{ $item->metode_pembayaran_label }}</td>
                                    <td><x-status-badge :status="$item->status" /></td>
                                    <td class="text-end">
                                        @if ($item->isLunas())
                                            <a href="{{ route('kasir.transaksi.nota', $item) }}"
                                               class="btn btn-outline-ns btn-sm btn-touch"
                                               aria-label="Lihat nota {{ $item->no_nota }}">Nota</a>
                                        @else
                                            <a href="{{ route('kasir.transaksi.pembayaran', $item) }}"
                                               class="btn btn-ns btn-sm btn-touch"
                                               aria-label="Lanjutkan pembayaran {{ $item->no_nota }}">Lanjutkan</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @if ($transaksi->hasPages())
            <div class="card-footer border-top-0 bg-white pt-0">
                {{ $transaksi->links() }}
            </div>
        @endif
    </div>
@endsection
