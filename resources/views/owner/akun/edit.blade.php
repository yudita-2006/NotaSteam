@extends('layouts.app')

@section('title', 'Akun Owner')

@section('content')
    <div class="mb-4">
        <p class="ns-muted small mb-1">Panel Pemilik</p>
        <h1 class="h3 ns-page-title mb-1">Akun Owner</h1>
        <p class="ns-muted mb-0">Informasi profil dan keamanan akun Anda.</p>
    </div>

    @php
        $user = auth()->user();
        $inisial = collect(explode(' ', $user->nama_lengkap ?? $user->username))
            ->filter()
            ->take(2)
            ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
            ->implode('');
    @endphp

    <div class="row g-4">
        <div class="col-12 col-lg-5">
            <div class="card ns-card h-100">
                <div class="card-body p-4 text-center">
                    <span class="ns-avatar mx-auto mb-3" style="width: 4.5rem; height: 4.5rem; font-size: 1.5rem;"
                          aria-hidden="true">{{ $inisial ?: 'O' }}</span>
                    <h2 class="h5 fw-bold mb-1">{{ $user->nama_lengkap ?? $user->username }}</h2>
                    <p class="ns-muted mb-1">Owner NotaSteam</p>
                    <p class="small ns-muted mb-0">Username: {{ $user->username }}</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="card ns-card mb-4">
                <div class="card-body p-4">
                    <h2 class="ns-section-title mb-1">Edit Nama Profil</h2>
                    <p class="ns-muted small mb-3">Nama ini tampil pada kepala halaman dan catatan aktivitas.</p>

                    <form method="POST" action="{{ route('owner.akun.update') }}" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label">Nama lengkap</label>
                            <input type="text"
                                   class="form-control form-control-lg @error('nama_lengkap') is-invalid @enderror"
                                   id="nama_lengkap"
                                   name="nama_lengkap"
                                   value="{{ old('nama_lengkap', $user->nama_lengkap) }}"
                                   maxlength="100"
                                   required>
                            @error('nama_lengkap')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" value="{{ $user->username }}" disabled>
                            <div class="form-text">Username tidak dapat diubah sendiri. Hubungi pengelola sistem bila perlu.</div>
                        </div>

                        <button type="submit" class="btn btn-ns btn-lg btn-touch w-100 mt-2">Simpan Perubahan</button>
                    </form>
                </div>
            </div>

            <div class="card ns-card">
                <div class="card-body p-4">
                    <h2 class="ns-section-title mb-1">Sesi & Keamanan</h2>
                    <p class="ns-muted small mb-3">Keluar dari akun pada perangkat ini setelah selesai menggunakan aplikasi.</p>

                    <button type="button"
                            class="btn btn-outline-danger btn-touch w-100"
                            data-bs-toggle="modal"
                            data-bs-target="#logoutModal">
                        Keluar dari Akun
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="logoutModalLabel">Keluar dari Akun</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">Pastikan tidak ada proses yang belum disimpan. Anda akan diarahkan kembali ke halaman Login.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-danger">Ya, Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
