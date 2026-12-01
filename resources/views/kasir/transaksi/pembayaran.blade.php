@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <a href="{{ route('kasir.dashboard') }}" class="small text-decoration-none">&larr; Kembali ke Dashboard</a>
            <h1 class="h3 ns-page-title mt-1 mb-0">Transaksi Aktif</h1>
        </div>
        <span class="badge text-bg-light border">{{ $antrean }} antrean aktif</span>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-5">
            <div class="card ns-card h-100">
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

                        <dt class="col-5 ns-muted fw-normal mb-0">Waktu</dt>
                        <dd class="col-7 mb-0">{{ $transaksi->tanggal->translatedFormat('d M Y, H:i') }}</dd>

                        <dt class="col-5 ns-muted fw-normal mb-0">Kasir</dt>
                        <dd class="col-7 mb-0">{{ $transaksi->kasir->nama_lengkap }}</dd>
                    </dl>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <span class="fw-semibold">Total tagihan</span>
                        <span class="ns-summary-value">{{ $transaksi->total_bayar_rupiah }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            @if ($transaksi->isMenungguVerifikasi())
                <div class="alert alert-warning" role="alert">
                    <p class="fw-semibold mb-1">Menunggu verifikasi pembayaran digital</p>
                    <p class="mb-0 small">
                        Periksa bukti transfer atau mutasi rekening. Setelah dana dipastikan masuk,
                        lakukan verifikasi manual agar status transaksi menjadi Lunas.
                    </p>
                </div>

                <div class="card ns-card">
                    <div class="card-body p-4">
                        <h2 class="ns-section-title mb-2">Verifikasi Pembayaran</h2>
                        <p class="ns-muted mb-3">
                            Transaksi akan berubah menjadi <strong>Lunas</strong> setelah Anda mengonfirmasi
                            pembayaran digital sebesar {{ $transaksi->total_bayar_rupiah }}.
                        </p>
                        <button type="button"
                                class="btn btn-ns btn-lg btn-touch w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#verifikasiModal">
                            Verifikasi Pembayaran
                        </button>
                    </div>
                </div>

                <div class="modal fade" id="verifikasiModal" tabindex="-1" aria-labelledby="verifikasiModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h2 class="modal-title fs-5" id="verifikasiModalLabel">Konfirmasi Verifikasi</h2>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body">
                                <p class="mb-2">
                                    Pastikan pembayaran digital sebesar
                                    <strong>{{ $transaksi->total_bayar_rupiah }}</strong>
                                    untuk plat <strong>{{ $transaksi->plat_nomor }}</strong> sudah diterima.
                                </p>
                                <p class="ns-muted small mb-0">Status transaksi akan berubah menjadi Lunas.</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <form method="POST" action="{{ route('kasir.transaksi.verifikasi', $transaksi) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-ns">Ya, Verifikasi</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="card ns-card">
                    <div class="card-body p-4">
                        <h2 class="ns-section-title mb-1">Pembayaran</h2>
                        <p class="ns-muted small mb-3">Pilih metode pembayaran yang digunakan pelanggan.</p>

                        <div class="row g-2 mb-3" role="radiogroup" aria-label="Metode pembayaran">
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="metode" id="metode-tunai"
                                       value="tunai" checked data-payment-toggle>
                                <label class="ns-option text-center" for="metode-tunai">Tunai</label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="metode" id="metode-digital"
                                       value="digital" data-payment-toggle>
                                <label class="ns-option text-center" for="metode-digital">Transfer / Digital</label>
                            </div>
                        </div>

                        <div data-payment-panel="tunai">
                            <form method="POST" action="{{ route('kasir.transaksi.bayar-tunai', $transaksi) }}">
                                @csrf

                                <label for="jumlah_bayar" class="form-label">Uang diterima</label>
                                <input type="number"
                                       class="form-control form-control-lg @error('jumlah_bayar') is-invalid @enderror"
                                       id="jumlah_bayar"
                                       name="jumlah_bayar"
                                       value="{{ old('jumlah_bayar') }}"
                                       min="{{ $transaksi->total_bayar }}"
                                       step="1"
                                       inputmode="numeric"
                                       placeholder="{{ $transaksi->total_bayar }}"
                                       data-cash-input
                                       data-total="{{ $transaksi->total_bayar }}"
                                       required>
                                @error('jumlah_bayar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <div class="d-flex justify-content-between align-items-center small mt-2">
                                    <span class="ns-muted">Kembalian</span>
                                    <span class="fw-semibold" data-cash-change>Rp 0</span>
                                </div>

                                <button type="submit" class="btn btn-ns btn-lg btn-touch w-100 mt-3">
                                    Bayar Tunai
                                </button>
                            </form>
                        </div>

                        <div data-payment-panel="digital" hidden>
                            <p class="ns-muted">
                                Periksa bukti transfer atau mutasi rekening. Setelah dana dipastikan masuk,
                                lanjutkan ke verifikasi manual. Status Lunas baru ditetapkan setelah verifikasi.
                            </p>
                            <form method="POST" action="{{ route('kasir.transaksi.pilih-digital', $transaksi) }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-ns btn-lg btn-touch w-100">
                                    Lanjut Verifikasi Transfer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
