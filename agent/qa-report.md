# Laporan QA Fase 3 — NotaSteam

**Tanggal:** 3 Desember 2026
**Branch:** `fase3`
**Lingkup:** pengujian dan QA menyeluruh halaman Kasir/Owner, alur transaksi, laporan, master data, akun, hak akses, responsivitas, aksesibilitas, validasi, dan edge case.
**Pendekatan:** audit kode, feature/unit test dengan SQLite in-memory, lint PHP, kompilasi Blade, dan smoke test melalui Apache di `http://localhost/NotaSteam/public`.

## Ringkasan Hasil

- **77 test lolos** (`php artisan test`), tanpa kegagalan.
- Seluruh halaman utama Kasir/Owner merespons **200** melalui Apache.
- Akses lintas peran merespons **403**; tamu dialihkan ke login (**302**).
- Aset CSS/JS sekarang dimuat dari subdirektori yang benar dan merespons **200**.
- Nota dan halaman transaksi lunas merespons **200**; halaman pembayaran untuk transaksi lunas mengalihkan ke halaman lunas.

## Bug dan Perbaikan

| # | Temuan | Dampak | Perbaikan | Regression test |
|---|---|---|---|---|
| 1 | `mix('css/app.css')` menghasilkan path root-relative (`/css/app.css`) saat aplikasi disajikan dari `/NotaSteam/public` | CSS/JS 404 di deployment Apache; tampilan dan interaksi rusak | Layout memakai `asset('css/app.css')` dan `asset('js/app.js')` | `QaTest::test_layout_memakai_url_aset_yang_menghormati_subdirektori` |
| 2 | Checkbox “Ingat saya” mengirim `on`, sedangkan aturan `boolean` menolak nilai tersebut | Login gagal saat pengguna mencentang “Ingat saya” | Checkbox diberi `value="1"`; `LoginRequest` menormalkan nilai checkbox | `AuthTest::test_checkbox_ingat_saya_mengirim_nilai_boolean`, `AuthTest::test_login_dengan_ingat_saya_menerima_nilai_checkbox_html` |
| 3 | Input `plat_nomor` berupa array memicu `TypeError` sebelum validasi | Respons 500 untuk input tidak wajar | Normalisasi hanya dilakukan bila nilai berupa string | `QaTest::test_input_plat_nomor_array_ditolak_tanpa_error_server` |
| 4 | Layanan bertarif Rp0 tidak dapat dibayar tunai karena validasi `min:1` | Transaksi gratis tidak bisa diselesaikan | Validasi diubah menjadi `min:0` dan pengecekan total memakai nilai numerik | `QaTest::test_layanan_gratis_dapat_dibayar_tunai` |
| 5 | Nominal tunai melebihi kapasitas kolom `unsignedInteger` dapat menyebabkan error/truncation | Pembayaran gagal atau nominal tersimpan salah | Ditambahkan `max:4294967295` dan pesan validasi | `QaTest::test_nominal_pembayaran_melebihi_kapasitas_kolom_ditolak` |
| 6 | Pencarian plat tanpa spasi (mis. `b1234xyz`) tidak menemukan data `B 1234 XYZ` | Kasir sulit menemukan transaksi | Kata kunci dinormalisasi dengan `PlatNomor::normalize()` sebagai alternatif pencarian | `QaTest::test_pencarian_plat_nomor_tanpa_spasi_tetap_menemukan_transaksi` |
| 7 | Urutan nomor nota rusak setelah 9999 transaksi/hari karena pengurutan leksikografis | Nomor nota duplikat/gagal dibuat | Pengurutan mempertimbangkan panjang nomor dan parsing urutan setelah prefix | `QaTest::test_nomor_nota_tetap_berurutan_setelah_9999` |
| 8 | Tombol aksi berulang (“Edit”, “Nonaktifkan”, “Nota”, “Lanjutkan”, “Hapus”) tidak memiliki konteks untuk pembaca layar | Aksesibilitas tabel/daftar kurang | Ditambahkan `aria-label` yang menyertakan nama/jenis/nomor nota; label username akun Owner dihubungkan ke input | Audit aksesibilitas + smoke test halaman |
| 9 | Teks ketentuan master data menyiratkan seluruh data historis disnapshot | Informasi menyesatkan karena nama master dapat berubah | Teks diubah menjadi “Transaksi lama tetap tersimpan dengan tarif saat transaksi dibuat.” | Pemeriksaan konten halaman |

## Matriks Pengujian

### Autentikasi dan Hak Akses

- Login Owner dan Kasir, kredensial salah, throttle 5 percobaan/menit, logout, dan redirect pengguna yang sudah login.
- Seluruh route Owner ditolak untuk Kasir; seluruh route Kasir ditolak untuk Owner.
- Seluruh route terlindungi mengalihkan tamu ke halaman login.
- Checkbox “Ingat saya” menghasilkan cookie remember dan token baru.

### Alur Transaksi Kasir

- Membuat transaksi dari master aktif, normalisasi plat, penolakan plat ganda aktif, dan penggunaan kembali plat setelah lunas.
- Pembayaran tunai kurang/tepat/lebih, kembalian, transaksi gratis, dan penolakan nominal di luar kapasitas kolom.
- Pembayaran digital, verifikasi manual, penolakan verifikasi sebelum memilih digital, dan penolakan tunai setelah memilih digital.
- Halaman pembayaran, lunas, nota, pencarian, pagination, dan pengecualian transaksi terhapus.
- Transaksi aktif tetap dapat dibayar setelah master data dinonaktifkan.

### Owner

- Dashboard hari ini hanya menghitung transaksi lunas.
- Laporan hanya memuat transaksi lunas, filter tanggal valid/tidak valid, rekap tunai/digital, dan empty state.
- Hapus transaksi lunas: khusus Owner, hanya status lunas, soft delete, rekap dihitung ulang, nomor nota tidak dipakai ulang, transaksi terhapus tidak dapat dihapus lagi.
- Master jenis motor/layanan: tambah, ubah, validasi unik, harga negatif/terlalu besar, aktif/nonaktif, dan pengaruh ke form transaksi.
- Akun Owner: ubah nama, validasi nama kosong, dan escape output.

### Tampilan, Responsivitas, dan Aksesibilitas

- Layout responsif Bootstrap 5, `table-responsive`, target sentuh 44px, label form, `aria-current`, `aria-live`, `aria-label`, fokus terlihat, dan modal dengan `aria-labelledby`.
- Mode cetak nota 80mm dan laporan; elemen navigasi/aksi disembunyikan saat cetak.
- Pemeriksaan statis: seluruh form POST memakai `@csrf`; output pengguna memakai escape Blade.

### Deployment Apache

| Pemeriksaan | Hasil |
|---|---|
| `GET /NotaSteam/public/login` | 200 |
| `GET /NotaSteam/public/css/app.css` | 200 |
| `GET /NotaSteam/public/js/app.js` | 200 |
| Owner: dashboard, laporan, jenis-layanan, tambah, akun | 200 |
| Kasir: dashboard, transaksi tersimpan, transaksi baru | 200 |
| Kasir membuka route Owner | 403 |
| Owner membuka route Kasir | 403 |
| Tamu membuka route Kasir | 302 ke login |
| Nota dan halaman lunas transaksi contoh | 200 |

## Perintah Verifikasi

```bash
php artisan test
php -l <file-php-yang-diubah>
php artisan optimize:clear
php artisan view:cache
```

## Keterbatasan yang Diketahui

1. **Transaksi aktif yang ditinggalkan tidak dapat dibatalkan/kedaluwarsa.** Transaksi `menunggu_pembayaran` atau `menunggu_verifikasi` akan terus menahan plat nomor yang sama dan muncul di antrean. PRD/kesepakatan hanya menetapkan tiga status, sehingga pembatalan atau cleanup otomatis memerlukan keputusan produk sebelum diimplementasikan.
2. **Owner tidak dapat membuka nota Kasir.** Ini konsekuensi pemisahan route per peran; jika Owner perlu mencetak ulang nota, perlu route baca-khusus Owner.
3. **Nama jenis motor/layanan mengikuti master data terbaru.** Tarif yang dibayar tersimpan di `total_bayar`, tetapi nama tidak disnapshot. Jika riwayat nama wajib permanen, perlu kolom snapshot pada transaksi.
4. **Bootstrap dimuat dari CDN.** Deployment tanpa akses internet perlu menyediakan aset Bootstrap secara lokal.
5. **Checklist produksi:** set `APP_DEBUG=false`, gunakan HTTPS, ganti akun/password contoh, dan pastikan `APP_URL`/konfigurasi web server sesuai lokasi aplikasi.

## File yang Diubah/Ditambahkan pada Fase 3

- `app/Http/Controllers/Kasir/TransaksiController.php`
- `app/Http/Requests/Auth/LoginRequest.php`
- `app/Http/Requests/Kasir/BayarTunaiRequest.php`
- `app/Http/Requests/Kasir/StoreTransaksiRequest.php`
- `app/Models/Transaksi.php`
- `resources/views/auth/login.blade.php`
- `resources/views/kasir/dashboard.blade.php`
- `resources/views/kasir/transaksi/index.blade.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/layouts/guest.blade.php`
- `resources/views/owner/akun/edit.blade.php`
- `resources/views/owner/jenis-layanan/form.blade.php`
- `resources/views/owner/jenis-layanan/index.blade.php`
- `resources/views/owner/laporan/index.blade.php`
- `tests/Feature/AccessControlTest.php` (baru)
- `tests/Feature/AuthTest.php`
- `tests/Feature/QaTest.php` (baru)
- `tests/Unit/SupportTest.php` (baru)
- `README.md`
- `agent/qa-report.md` (baru)
- `agent/tasklist.md`
