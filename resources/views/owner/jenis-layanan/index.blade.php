@extends('layouts.app')

@section('title', 'Jenis Motor & Layanan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="ns-muted small mb-1">Panel Pemilik</p>
            <h1 class="h3 ns-page-title mb-1">Jenis Motor & Layanan</h1>
            <p class="ns-muted mb-0">Kelola tarif layanan cuci untuk setiap jenis motor.</p>
        </div>
        <a href="{{ route('owner.jenis-layanan.create') }}" class="btn btn-ns btn-lg btn-touch">Tambah Data</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6">
            <x-summary-card title="Jenis Motor Aktif"
                :value="$totalAktif . ' jenis'"
                hint="Tersedia untuk transaksi baru" />
        </div>
        <div class="col-12 col-sm-6">
            <x-summary-card title="Total Data"
                :value="$jenisMotor->count() . ' data'"
                hint="Termasuk data yang tidak aktif" />
        </div>
    </div>

    <div class="card ns-card">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="ns-section-title mb-0">Master Layanan</h2>
                <span class="badge text-bg-light border">{{ $jenisMotor->count() }} jenis motor</span>
            </div>

            @if ($jenisMotor->isEmpty())
                <x-empty-state title="Belum ada jenis motor"
                    message="Tambahkan jenis motor dan layanan agar Kasir dapat membuat transaksi.">
                    <a href="{{ route('owner.jenis-layanan.create') }}" class="btn btn-ns btn-touch mt-3">
                        Tambah Data Pertama
                    </a>
                </x-empty-state>
            @else
                <div class="list-group list-group-flush">
                    @foreach ($jenisMotor as $motor)
                        <div class="list-group-item px-0 py-3">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                                <div>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <p class="fw-semibold mb-0">{{ $motor->nama_jenis }}</p>
                                        @if ($motor->is_active)
                                            <span class="badge text-bg-success">Aktif</span>
                                        @else
                                            <span class="badge text-bg-secondary">Tidak Aktif</span>
                                        @endif
                                    </div>
                                    <p class="small ns-muted mb-1">{{ $motor->deskripsi ?: 'Tanpa deskripsi' }}</p>
                                    @if ($motor->layanan)
                                        <p class="small mb-0">
                                            {{ $motor->layanan->nama_layanan }} &middot;
                                            <span class="fw-semibold">{{ $motor->layanan->harga_rupiah }}</span>
                                        </p>
                                    @else
                                        <p class="small text-danger mb-0">Layanan belum tersedia.</p>
                                    @endif
                                </div>

                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('owner.jenis-layanan.edit', $motor) }}"
                                       class="btn btn-outline-ns btn-sm btn-touch"
                                       aria-label="Edit {{ $motor->nama_jenis }}">Edit</a>

                                    <button type="button"
                                            class="btn {{ $motor->is_active ? 'btn-outline-danger' : 'btn-outline-success' }} btn-sm btn-touch"
                                            data-bs-toggle="modal"
                                            data-bs-target="#statusModal-{{ $motor->id }}"
                                            aria-label="{{ $motor->is_active ? 'Nonaktifkan' : 'Aktifkan' }} {{ $motor->nama_jenis }}">
                                        {{ $motor->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="statusModal-{{ $motor->id }}" tabindex="-1"
                             aria-labelledby="statusModalLabel-{{ $motor->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h2 class="modal-title fs-5" id="statusModalLabel-{{ $motor->id }}">
                                            {{ $motor->is_active ? 'Nonaktifkan Data' : 'Aktifkan Data' }}
                                        </h2>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body">
                                        @if ($motor->is_active)
                                            <p class="mb-2">
                                                Jenis motor <strong>{{ $motor->nama_jenis }}</strong> beserta layanannya
                                                tidak akan tersedia untuk transaksi baru.
                                            </p>
                                            <p class="ns-muted small mb-0">Riwayat transaksi lama tetap tersimpan.</p>
                                        @else
                                            <p class="mb-0">
                                                Jenis motor <strong>{{ $motor->nama_jenis }}</strong> beserta layanannya
                                                akan tersedia kembali untuk transaksi baru.
                                            </p>
                                        @endif
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                        <form method="POST" action="{{ route('owner.jenis-layanan.status', $motor) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn {{ $motor->is_active ? 'btn-danger' : 'btn-ns' }}">
                                                {{ $motor->is_active ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan' }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
