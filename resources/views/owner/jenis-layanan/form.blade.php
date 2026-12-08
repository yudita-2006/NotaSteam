@extends('layouts.app')

@section('title', $title)

@section('content')
    <div class="mb-4">
        <a href="{{ route('owner.jenis-layanan.index') }}" class="small text-decoration-none">&larr; Kembali</a>
        <h1 class="h3 ns-page-title mt-1 mb-1">{{ $title }}</h1>
        <p class="ns-muted mb-0">Satu jenis motor memiliki satu layanan dengan tarif tetap.</p>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card ns-card">
                <div class="card-body p-4">
                    <form method="POST" action="{{ $action }}" novalidate>
                        @csrf
                        @if ($method !== 'POST')
                            @method($method)
                        @endif

                        <h2 class="ns-section-title mb-3">Jenis Motor</h2>

                        <div class="mb-3">
                            <label for="nama_jenis" class="form-label">Nama jenis motor</label>
                            <input type="text"
                                   class="form-control form-control-lg @error('nama_jenis') is-invalid @enderror"
                                   id="nama_jenis"
                                   name="nama_jenis"
                                   value="{{ old('nama_jenis', $jenisMotor->nama_jenis ?? '') }}"
                                   placeholder="Contoh: Motor Matic"
                                   maxlength="50"
                                   required>
                            @error('nama_jenis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="deskripsi" class="form-label">Deskripsi <span class="ns-muted">(opsional)</span></label>
                            <input type="text"
                                   class="form-control @error('deskripsi') is-invalid @enderror"
                                   id="deskripsi"
                                   name="deskripsi"
                                   value="{{ old('deskripsi', $jenisMotor->deskripsi ?? '') }}"
                                   placeholder="Contoh: Matic 110-125cc"
                                   maxlength="100">
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <h2 class="ns-section-title mb-3">Layanan & Tarif</h2>

                        <div class="mb-3">
                            <label for="nama_layanan" class="form-label">Nama layanan</label>
                            <input type="text"
                                   class="form-control form-control-lg @error('nama_layanan') is-invalid @enderror"
                                   id="nama_layanan"
                                   name="nama_layanan"
                                   value="{{ old('nama_layanan', $jenisMotor->layanan->nama_layanan ?? '') }}"
                                   placeholder="Contoh: Cuci Bersih"
                                   maxlength="50"
                                   required>
                            @error('nama_layanan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga layanan (Rp)</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text">Rp</span>
                                <input type="number"
                                       class="form-control @error('harga') is-invalid @enderror"
                                       id="harga"
                                       name="harga"
                                       value="{{ old('harga', $jenisMotor->layanan->harga ?? '') }}"
                                       min="0"
                                       max="100000000"
                                       step="1"
                                       inputmode="numeric"
                                       placeholder="15000"
                                       required>
                                @error('harga')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text">Masukkan angka tanpa titik atau koma. Contoh: 15000.</div>
                        </div>

                        <div class="d-grid gap-2 d-sm-flex mt-4">
                            <button type="submit" class="btn btn-ns btn-lg btn-touch flex-fill">
                                {{ $jenisMotor ? 'Simpan Perubahan' : 'Simpan Data' }}
                            </button>
                            <a href="{{ route('owner.jenis-layanan.index') }}"
                               class="btn btn-outline-ns btn-lg btn-touch flex-fill">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card ns-card">
                <div class="card-body p-4">
                    <h2 class="ns-section-title mb-2">Ketentuan Data</h2>
                    <ul class="small ns-muted ps-3 mb-0">
                        <li class="mb-2">Setiap jenis motor hanya memiliki satu layanan dan satu tarif.</li>
                        <li class="mb-2">Harga harus berupa angka dan tidak boleh negatif.</li>
                        <li class="mb-2">Data yang dinonaktifkan tidak muncul pada transaksi baru.</li>
                        <li>Transaksi lama tetap tersimpan dengan tarif saat transaksi dibuat.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
