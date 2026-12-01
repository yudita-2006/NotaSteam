@extends('layouts.app')

@section('title', 'Transaksi Baru')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <a href="{{ route('kasir.dashboard') }}" class="small text-decoration-none">&larr; Kembali ke Dashboard</a>
            <h1 class="h3 ns-page-title mt-1 mb-0">Transaksi Baru</h1>
        </div>
        <a href="{{ route('kasir.transaksi.index') }}" class="btn btn-outline-ns btn-touch">Transaksi Tersimpan</a>
    </div>

    <form method="POST" action="{{ route('kasir.transaksi.store') }}" class="row g-4">
        @csrf

        <div class="col-12 col-lg-7">
            <div class="card ns-card h-100">
                <div class="card-body p-4">
                    <h2 class="ns-section-title mb-1">1. Pilih jenis motor</h2>
                    <p class="ns-muted small mb-3">Daftar ini diambil dari master data jenis motor yang aktif.</p>

                    @forelse ($jenisMotor as $motor)
                        <div class="mb-2">
                            <input type="radio"
                                   class="btn-check"
                                   name="jenis_motor_id"
                                   id="motor-{{ $motor->id }}"
                                   value="{{ $motor->id }}"
                                   data-motor-option
                                   data-layanan="{{ $motor->layanan->nama_layanan }}"
                                   data-harga-rupiah="{{ $motor->layanan->harga_rupiah }}"
                                   @checked((string) old('jenis_motor_id', $selectedId) === (string) $motor->id)
                                   required>
                            <label class="ns-option" for="motor-{{ $motor->id }}">
                                <span class="d-flex justify-content-between align-items-start gap-3">
                                    <span>
                                        <span class="ns-option-title d-block">{{ $motor->nama_jenis }}</span>
                                        <span class="small ns-muted">{{ $motor->layanan->nama_layanan }}</span>
                                    </span>
                                    <span class="fw-semibold text-nowrap">{{ $motor->layanan->harga_rupiah }}</span>
                                </span>
                            </label>
                        </div>
                    @empty
                        <x-empty-state title="Belum ada jenis motor aktif"
                            message="Hubungi Owner untuk menambahkan jenis motor dan layanan terlebih dahulu." />
                    @endforelse

                    @error('jenis_motor_id')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card ns-card mb-3">
                <div class="card-body p-4">
                    <h2 class="ns-section-title mb-1">2. Plat nomor kendaraan</h2>
                    <p class="ns-muted small mb-3">Tulis sesuai STNK. Huruf akan otomatis menjadi kapital.</p>

                    <label for="plat_nomor" class="form-label">Nomor Plat</label>
                    <input type="text"
                           class="form-control form-control-lg @error('plat_nomor') is-invalid @enderror"
                           id="plat_nomor"
                           name="plat_nomor"
                           value="{{ old('plat_nomor') }}"
                           placeholder="Contoh: B 1234 XYZ"
                           maxlength="15"
                           autocomplete="off"
                           data-uppercase
                           required>
                    @error('plat_nomor')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">
                        Plat nomor wajib diisi dan tidak boleh sama dengan transaksi aktif lainnya.
                    </div>
                </div>
            </div>

            <div class="card ns-card mb-3" aria-live="polite">
                <div class="card-body p-4">
                    <p class="ns-muted small mb-1">Layanan terpilih</p>
                    <p class="fw-semibold mb-1" data-summary-service>Belum memilih motor</p>
                    <p class="ns-summary-value mb-0" data-summary-price>Rp 0</p>
                </div>
            </div>

            <button class="btn btn-ns btn-lg btn-touch w-100" type="submit"
                    {{ $jenisMotor->isEmpty() ? 'disabled' : '' }}>
                Simpan Transaksi
            </button>
        </div>
    </form>
@endsection
