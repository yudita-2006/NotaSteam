# Tasklist NotaSteam

**Proyek:** NotaSteam — Aplikasi Web Pencucian Motor Petrol
**Sumber:** `agent/prd.md`, `agent/design.md`, `agent/task-instruction.md`
**Progress:** 100% (72 task)

> Aturan: setiap task atau grup task yang selesai ditandai `[x] ✅`, diberi catatan file yang dibuat/diubah, lalu persentase progress diperbarui sebelum melapor.

## 1. Project Setup & Configuration

- [x] ✅ Task 1.1 - Membuat `.agents/tasklist.md` dan struktur progress `[Mudah]` (Selesai)
  - Catatan: dibuat `.agents/tasklist.md` berisi 66 task untuk 10 kategori.
- [x] ✅ Task 1.2 - Konfigurasi nama aplikasi, timezone, locale, dan paginator `[Mudah]` (Selesai)
  - Catatan: `config/app.php` (timezone `Asia/Jakarta`, locale `id`, faker `id_ID`), `.env`, `.env.example`, `app/Providers/AppServiceProvider.php` (`Paginator::useBootstrapFive()`).
- [x] ✅ Task 1.3 - Menyiapkan aset Bootstrap 5.3.3, CSS identitas, dan JS dasar `[Sedang]` (Selesai)
  - Catatan: Bootstrap 5.3.3 CDN di layout; `resources/css/app.css` (token warna, kartu, tombol, option, nota, print); `resources/js/app.js` (auto-uppercase, auto-dismiss alert); pin `webpack@5.99.9` di `package.json` agar Mix 6 dapat build. Output `public/css/app.css`, `public/js/app.js`, `public/mix-manifest.json`.
- [x] ✅ Task 1.4 - Membuat layout `app`/`guest` dan navbar per peran `[Sedang]` (Selesai)
  - Catatan: `resources/views/layouts/app.blade.php`, `layouts/guest.blade.php`, `partials/header.blade.php`. Navbar menampilkan menu berbeda untuk Owner dan Kasir, avatar inisial, dan form logout.
- [x] ✅ Task 1.5 - Membuat partial flash, status badge, summary card, dan empty state `[Mudah]` (Selesai)
  - Catatan: `partials/flash.blade.php`, `components/status-badge.blade.php`, `components/summary-card.blade.php`, `components/empty-state.blade.php`.
- [x] ✅ Task 1.6 - Verifikasi build aset dan kompilasi Blade `[Mudah]` (Selesai)
  - Catatan: `npm run dev` sukses (CSS 6.09 KiB, JS 7.04 KiB); `php artisan view:cache` sukses; render `layouts.guest` berhasil.


## 2. Database & Migration

- [x] ✅ Task 2.1 - Menambahkan kolom `username`, `nama_lengkap`, `peran` pada `users` dan memperbarui factory `[Sedang]` (Selesai)
  - Catatan: `database/migrations/2026_12_01_000001_add_notasteam_fields_to_users_table.php`, `database/factories/UserFactory.php` (state `owner()` dan `kasir()`).
- [x] ✅ Task 2.2 - Membuat migrasi `jenis_motor` `[Mudah]` (Selesai)
  - Catatan: `database/migrations/2026_12_01_000002_create_jenis_motor_table.php` (`nama_jenis` unik, `deskripsi`, `is_active`).
- [x] ✅ Task 2.3 - Membuat migrasi `layanan` dengan unique `jenis_motor_id` `[Mudah]` (Selesai)
  - Catatan: `database/migrations/2026_12_01_000003_create_layanan_table.php` (FK ke `jenis_motor`, `harga` unsigned, unique satu layanan per jenis motor).
- [x] ✅ Task 2.4 - Membuat migrasi `transaksi` `[Sedang]` (Selesai)
  - Catatan: `database/migrations/2026_12_01_000004_create_transaksi_table.php` (`no_nota` unik, status, metode, total/jumlah bayar, verifikasi, index tanggal+status dan plat+status).
- [x] ✅ Task 2.5 - Membuat seeder akun Owner/Kasir dan master data contoh `[Sedang]` (Selesai)
  - Catatan: `database/seeders/DatabaseSeeder.php` — akun `owner/owner123`, `kasir/kasir123`; 4 jenis motor dan layanan contoh Rp15.000. Harga dan kredensial wajib diganti sebelum produksi.
- [x] ✅ Task 2.6 - Menjalankan migrasi + seeder dan verifikasi skema `[Mudah]` (Selesai)
  - Catatan: `php artisan migrate --seed` sukses; verifikasi 2 user, 4 jenis motor, 4 layanan; relasi `JenisMotor::layanan` berfungsi.

## 3. Models & Relationships

- [x] ✅ Task 3.1 - Model `User`: relasi, helper peran, dan fillable `[Mudah]` (Selesai)
  - Catatan: `app/Models/User.php` — `isOwner()`, `isKasir()`, `transaksi()`, `verifikasiTransaksi()`, accessor `initials`.
- [x] ✅ Task 3.2 - Model `JenisMotor`: relasi dan scope aktif `[Mudah]` (Selesai)
  - Catatan: `app/Models/JenisMotor.php` — tabel `jenis_motor`, `layanan()`, `transaksi()`, scope `aktif`.
- [x] ✅ Task 3.3 - Model `Layanan`: relasi dan scope aktif `[Mudah]` (Selesai)
  - Catatan: `app/Models/Layanan.php` — tabel `layanan`, relasi `jenisMotor()`, scope `aktif`, accessor `harga_rupiah`.
- [x] ✅ Task 3.4 - Model `Transaksi`: relasi, scope, label status, dan generator `no_nota` `[Sedang]` (Selesai)
  - Catatan: `app/Models/Transaksi.php` — konstanta status/metode, relasi kasir/verifikator, scope `lunas`/`aktif`/`padaTanggal`, accessor label & rupiah, generator `NS-YYYYMMDD-0001`.
- [x] ✅ Task 3.5 - Helper normalisasi plat nomor kendaraan `[Mudah]` (Selesai)
  - Catatan: `app/Support/PlatNomor.php` (`compact`, `normalize`) dan `app/Support/Rupiah.php` (`format`).


## 4. Backend Logic

- [x] ✅ Task 4.1 - Login/logout berbasis username, rate limit, dan route dasar per peran `[Sedang]` (Selesai)
  - Catatan: `app/Http/Requests/Auth/LoginRequest.php` (validasi + throttle 5/menit per username+IP + pesan Indonesia), `app/Http/Controllers/Auth/LoginController.php` (login, logout, regenerasi session, redirect per peran), `routes/web.php` (route `login`, `login.attempt`, `logout`, `home`).
- [x] ✅ Task 4.2 - Middleware `EnsureRole` dan redirect `/` sesuai peran `[Mudah]` (Selesai)
  - Catatan: `app/Http/Middleware/EnsureRole.php`, alias `role` di `app/Http/Kernel.php`, `RedirectIfAuthenticated` dan `RouteServiceProvider::HOME` diarahkan sesuai peran.
- [x] ✅ Task 4.3 - Dashboard Kasir: antrean aktif dan transaksi terbaru `[Sedang]` (Selesai)
  - Catatan: `Kasir\DashboardController@index` memuat antrean aktif, 5 transaksi terbaru, dan jenis motor aktif; tampilan `kasir/dashboard.blade.php`.
- [x] ✅ Task 4.4 - Transaksi 1: simpan transaksi, validasi plat, dan cegah duplikat aktif `[Sedang]` (Selesai)
  - Catatan: `StoreTransaksiRequest` (normalisasi + validasi plat), `Kasir\TransaksiController@store` (DB transaction, cek duplikat aktif dengan lock, nomor nota otomatis, tarif dari layanan aktif).
- [x] ✅ Task 4.5 - Transaksi 2: pembayaran tunai dan validasi nominal `[Sedang]` (Selesai)
  - Catatan: `BayarTunaiRequest` menolak nominal < total; `TransaksiController@bayarTunai` menyimpan metode, jumlah bayar, status Lunas, dan verifikator; kembalian dihitung accessor.
- [x] ✅ Task 4.6 - Transaksi 2: pembayaran digital dan verifikasi manual `[Sedang]` (Selesai)
  - Catatan: `pilihDigital` mengubah status ke `menunggu_verifikasi`; `verifikasi` hanya mengizinkan dari status tersebut dan mencatat `verified_at`/`verified_by`.
- [x] ✅ Task 4.7 - Transaksi 3: halaman transaksi lunas `[Mudah]` (Selesai)
  - Catatan: `TransaksiController@lunas` hanya menampilkan transaksi Lunas; redirect ke pembayaran bila belum lunas.
- [x] ✅ Task 4.8 - Nota digital dan otorisasi khusus transaksi lunas `[Sedang]` (Selesai)
  - Catatan: `TransaksiController@nota` menolak transaksi belum lunas; tampilan `kasir/transaksi/nota.blade.php` + CSS cetak 80mm.
- [x] ✅ Task 4.9 - Transaksi Tersimpan: daftar, filter, dan pagination `[Sedang]` (Selesai)
  - Catatan: `TransaksiController@index` dengan pencarian plat/nomor nota (`q`), pagination 10 + `withQueryString`, pesan kosong informatif.
- [x] ✅ Task 4.10 - Dashboard Owner: ringkasan hari ini dan aktivitas terbaru `[Sedang]` (Selesai)
  - Catatan: `Owner\DashboardController@index` menghitung pendapatan, jumlah kendaraan, tunai, digital, antrean aktif, dan 5 aktivitas lunas terbaru.
- [x] ✅ Task 4.11 - Laporan Pendapatan: filter tanggal, rekap, dan daftar transaksi lunas `[Sedang]` (Selesai)
  - Catatan: `Owner\LaporanController@index` memvalidasi tanggal, hanya query `lunas()`, rekap total/kendaraan/tunai/digital, daftar transaksi, dan mode cetak.
- [x] ✅ Task 4.12 - CRUD Jenis & Layanan Motor untuk Owner `[Sedang]` (Selesai)
  - Catatan: `Owner\JenisLayananController` (index/create/store/edit/update/toggleStatus), `JenisLayananRequest` (unik nama jenis, harga ≥ 0), satu layanan per jenis motor, nonaktif tanpa hapus permanen.
- [x] ✅ Task 4.13 - Akun Owner: ubah nama profil dan keluar `[Mudah]` (Selesai)
  - Catatan: `Owner\AkunController@edit/update`, `UpdateProfilRequest`, modal konfirmasi logout, update `nama_lengkap` dan `name`.

## 5. Security

- [x] ✅ Task 5.1 - FormRequest dan pesan validasi Bahasa Indonesia `[Sedang]` (Selesai)
  - Catatan: `LoginRequest`, `StoreTransaksiRequest`, `BayarTunaiRequest`, `JenisLayananRequest`, `UpdateProfilRequest`; pesan validasi seluruhnya Bahasa Indonesia.
- [x] ✅ Task 5.2 - Throttle login dan regenerasi session `[Mudah]` (Selesai)
  - Catatan: `RateLimiter` 5 percobaan/menit pada `LoginRequest`; `session()->regenerate()` setelah login dan invalidasi session saat logout.
- [x] ✅ Task 5.3 - Cakupan middleware role pada seluruh route `[Mudah]` (Selesai)
  - Catatan: seluruh route Kasir memakai `auth,role:kasir`; seluruh route Owner memakai `auth,role:owner`; logout memakai `auth`.
- [x] ✅ Task 5.4 - Audit CSRF, XSS, dan password hashing `[Sedang]` (Selesai)
  - Catatan: seluruh form POST memakai `@csrf`; output Blade di-escape; password disimpan sebagai hash (`Hash::make`/`bcrypt` di seeder dan factory), `password`/`remember_token` di `$hidden`.
- [x] ✅ Task 5.5 - Otorisasi transisi status dan akses nota `[Sedang]` (Selesai)
  - Catatan: verifikasi hanya dari `menunggu_verifikasi`; pembayaran tunai ditolak bila sudah memilih digital; nota/lunas hanya untuk status Lunas; duplikat plat hanya dicek pada transaksi aktif.
- [x] ✅ Task 5.6 - Validasi dan normalisasi plat, harga, serta nominal pembayaran `[Sedang]` (Selesai)
  - Catatan: `PlatNomor::normalize` + regex, `harga` integer ≥ 0, `jumlah_bayar` integer ≥ total tagihan, validasi tanggal laporan.

## 6. Frontend & Blade Views

- [x] ✅ Task 6.1 - Halaman Login `[Sedang]` (Selesai)
  - Catatan: `auth/login.blade.php` + `auth/partials/forgot-password-modal.blade.php`; toggle password, modal Lupa Password, tampilan Bootstrap 5 responsif.
- [x] ✅ Task 6.2 - Dashboard Kasir `[Sedang]` (Selesai)
  - Catatan: `kasir/dashboard.blade.php` — sapaan, tanggal, antrean aktif dengan tombol lanjut, pilihan jenis motor, transaksi terbaru.
- [x] ✅ Task 6.3 - Halaman Transaksi 1 `[Sedang]` (Selesai)
  - Catatan: `kasir/transaksi/create.blade.php` — kartu pilihan motor, ringkasan layanan/harga via JS, input plat auto-uppercase, empty state.
- [x] ✅ Task 6.4 - Halaman Transaksi 2 `[Sedang]` (Selesai)
  - Catatan: `kasir/transaksi/pembayaran.blade.php` — rincian transaksi, toggle Tunai/Digital, input nominal + kembalian, panel verifikasi + modal konfirmasi.
- [x] ✅ Task 6.5 - Halaman Transaksi 3 `[Mudah]` (Selesai)
  - Catatan: `kasir/transaksi/lunas.blade.php` — ikon sukses, rincian pembayaran, tombol transaksi baru dan nota.
- [x] ✅ Task 6.6 - Halaman Nota dan CSS cetak `[Sedang]` (Selesai)
  - Catatan: `kasir/transaksi/nota.blade.php`, `.ns-receipt`, `@media print` (80mm, sembunyikan navigasi/tombol).
- [x] ✅ Task 6.7 - Halaman Transaksi Tersimpan `[Sedang]` (Selesai)
  - Catatan: `kasir/transaksi/index.blade.php` — pencarian, tabel responsif, badge status, aksi Nota/Lanjutkan, pagination.
- [x] ✅ Task 6.8 - Dashboard Owner `[Sedang]` (Selesai)
  - Catatan: `owner/dashboard.blade.php` — empat kartu ringkasan, aktivitas terbaru, status kesiapan closing.
- [x] ✅ Task 6.9 - Halaman Laporan Pendapatan `[Sedang]` (Selesai)
  - Catatan: `owner/laporan/index.blade.php` — pemilih tanggal, rekap, tabel transaksi lunas, empty state, mode cetak.
- [x] ✅ Task 6.10 - Halaman Jenis & Layanan Motor `[Sedang]` (Selesai)
  - Catatan: `owner/jenis-layanan/index.blade.php` dan `form.blade.php`; kartu master, status aktif, modal konfirmasi nonaktif/aktif.
- [x] ✅ Task 6.11 - Halaman Akun Owner `[Mudah]` (Selesai)
  - Catatan: `owner/akun/edit.blade.php` — avatar inisial, nama/peran/username, form edit nama, modal logout.
- [x] ✅ Task 6.12 - Responsive dan aksesibilitas seluruh halaman `[Sedang]` (Selesai)
  - Catatan: layout responsif (`.container`, grid, table-responsive), target sentuh `btn-touch` 44px, label form, `aria-label`/`aria-live`/`aria-current`, fokus terlihat, kontras mengikuti token warna.

## 7. JavaScript & Realtime Features

- [x] ✅ Task 7.1 - Toggle metode pembayaran dan input nominal tunai `[Sedang]` (Selesai)
  - Catatan: panel Tunai/Digital via `data-payment-toggle`/`data-payment-panel`; kembalian dihitung otomatis dengan `Intl.NumberFormat('id-ID')`.
- [x] ✅ Task 7.2 - Modal konfirmasi verifikasi, nonaktifkan data, dan keluar `[Sedang]` (Selesai)
  - Catatan: modal Bootstrap pada pembayaran, master jenis layanan, dan akun Owner.
- [x] ✅ Task 7.3 - Format plat nomor dan auto-uppercase `[Mudah]` (Selesai)
  - Catatan: `data-uppercase` pada input plat + normalisasi server-side `PlatNomor`.
- [x] ✅ Task 7.4 - Toast auto-dismiss dan indikator loading `[Mudah]` (Selesai)
  - Catatan: `alert-auto` ditutup otomatis 4,5 detik; form POST menampilkan status “Memproses…”, `aria-busy`, dan mencegah submit ganda.
- [x] ✅ Task 7.5 - Catatan N/A realtime: tidak ada kebutuhan realtime di PRD `[Mudah]` (N/A)
  - Catatan: PRD tidak memerlukan realtime/broadcasting; tidak diimplementasikan.

## 8. Additional Features

- [x] ✅ Task 8.1 - Empty state dan system message konsisten `[Mudah]` (Selesai)
  - Catatan: komponen `x-empty-state` dipakai pada dashboard, transaksi, laporan, dan master data; flash Bootstrap konsisten.
- [x] ✅ Task 8.2 - Cetak nota melalui browser dan mode print `[Sedang]` (Selesai)
  - Catatan: tombol `window.print()` + `@media print` 80mm pada `app.css` dan `kasir/transaksi/nota.blade.php`.
- [x] ✅ Task 8.3 - Cetak laporan pendapatan `[Mudah]` (Selesai)
  - Catatan: tombol Cetak Laporan, header cetak khusus, sembunyikan filter/tombol saat print.
- [x] ✅ Task 8.4 - Catatan N/A sound notification: tidak ada di PRD `[Mudah]` (N/A)
  - Catatan: tidak ada kebutuhan notifikasi suara; tidak diimplementasikan.
- [x] ✅ Task 8.5 - Catatan N/A share: tidak ada di PRD `[Mudah]` (N/A)
  - Catatan: tidak ada kebutuhan fitur berbagi; nota hanya ditampilkan/dicetak dari aplikasi.

## 9. Cleanup Command & Scheduler

- [x] ✅ Task 9.1 - Evaluasi kebutuhan cleanup data transaksi `[Mudah]` (Selesai)
  - Catatan: PRD tidak menetapkan retensi/penghapusan otomatis; data transaksi diperlukan untuk laporan dan riwayat, sehingga tidak ada cleanup.
- [x] ✅ Task 9.2 - Implementasi command dan scheduler jika disetujui `[Sedang]` (N/A)
  - Catatan: tidak disetujui/tidak diperlukan; tidak ada command atau scheduler tambahan.
- [x] ✅ Task 9.3 - Catatan keputusan cleanup/scheduler `[Mudah]` (Selesai)
  - Catatan: keputusan N/A didokumentasikan di sini dan README; rekap harian dihitung saat laporan dibuka, bukan lewat scheduler.

## 10. Final Polish & Bug Fixes

- [x] ✅ Task 10.1 - Feature test autentikasi dan hak akses peran `[Sedang]` (Selesai)
  - Catatan: `tests/Feature/AuthTest.php` — 10 test (login owner/kasir, kredensial salah, throttle login, akses lintas peran, redirect, logout).
- [x] ✅ Task 10.2 - Feature test transaksi, pembayaran, dan nota `[Sedang]` (Selesai)
  - Catatan: `tests/Feature/TransaksiTest.php` — pembuatan transaksi, validasi plat, duplikat aktif, tunai, digital, verifikasi, nota, pencarian.
- [x] ✅ Task 10.3 - Feature test laporan dan master data `[Sedang]` (Selesai)
  - Catatan: `tests/Feature/OwnerTest.php` — dashboard, laporan (filter/tanggal/lunas), CRUD master, validasi harga, akun; `HalamanSmokeTest.php` merender seluruh halaman Kasir/Owner/Login.
- [x] ✅ Task 10.4 - QA manual semua halaman pada mobile dan desktop `[Sedang]` (Selesai)
  - Catatan: smoke test seluruh halaman lolos; struktur responsif (grid, table-responsive), target sentuh, dan aksesibilitas dasar diperiksa. QA visual pada perangkat fisik tetap disarankan sebelum produksi.
- [x] ✅ Task 10.5 - Perbaikan bug, dokumentasi, dan finalisasi progress `[Sedang]` (Selesai)
  - Catatan: `README.md` ditulis ulang (instalasi, akun, alur status, testing), `AGENTS.md` diperbarui, `.env.example` diselaraskan; seluruh 42 test lolos; progress final 100%.

## 11. Debugging Deployment (2026-12-01)

- [x] ✅ Investigasi error halaman Laporan Pendapatan, Jenis & Layanan, dan Akun Owner (Selesai)
  - Penyebab: Apache menyajikan clone deployment `C:\xampp\htdocs\NotaSteam` yang belum lengkap. `routes/web.php` di clone tersebut sudah menunjuk `Owner\LaporanController`, `Owner\JenisLayananController`, dan `Owner\AkunController`, tetapi file controller, request, dan view-nya belum tersalin. Dashboard Owner tetap bisa dibuka karena controller dan view-nya sudah ada.
  - Bukti: error `BindingResolutionException: Target class [App\Http\Controllers\Owner\LaporanController] does not exist` dengan path `C:\xampp\htdocs\NotaSteam\vendor\...`; request HTTP ke `/owner/laporan`, `/owner/jenis-layanan`, dan `/owner/akun` mengembalikan 500, sedangkan `/owner` mengembalikan 200.
  - Perbaikan: menyinkronkan `app/`, `resources/`, `tests/`, `public/css`, `public/js`, `public/mix-manifest.json`, README, AGENTS, dan `.agents` dari workspace ke clone deployment; tidak menimpa `.env`, database, `storage`, `vendor`, atau `node_modules`. Lalu `php artisan optimize:clear` dan `php artisan view:cache` di clone deployment.
  - Hasil: seluruh halaman Owner dan Kasir yang diuji via Apache mengembalikan 200; akses lintas peran mengembalikan 403; 42 test lolos di workspace dan clone deployment.

## 12. Fase 2 Lanjutan — Hapus Transaksi (2026-12-03)

- [x] ✅ Task 12.1 - Menambahkan soft delete pada transaksi `[Sedang]` (Selesai)
  - Catatan: `database/migrations/2026_12_03_000001_add_soft_deletes_to_transaksi_table.php`; `app/Models/Transaksi.php` memakai `SoftDeletes` dan `generateNoNota()` memakai `withTrashed()` agar nomor nota tidak dipakai ulang.
- [x] ✅ Task 12.2 - Route dan aksi hapus khusus Owner `[Sedang]` (Selesai)
  - Catatan: `routes/web.php` (`DELETE owner/laporan/transaksi/{transaksi}`); `app/Http/Controllers/Owner/LaporanController@destroy` (validasi tanggal, hanya status lunas, soft delete, redirect ke tanggal laporan).
- [x] ✅ Task 12.3 - Tombol dan modal konfirmasi hapus di Laporan Pendapatan `[Sedang]` (Selesai)
  - Catatan: `resources/views/owner/laporan/index.blade.php` — kolom Aksi, tombol Hapus, modal berisi nomor nota/kendaraan/layanan/total, form `@csrf` + `@method('DELETE')`, hidden tanggal, dan `no-print`.
- [x] ✅ Task 12.4 - Pengujian hapus transaksi `[Sedang]` (Selesai)
  - Catatan: `tests/Feature/OwnerTest.php` — 9 test baru (Owner hapus, Kasir 403, transaksi lain aman, laporan dihitung ulang, laporan tanggal sebelumnya dihitung ulang, non-lunas 403, nomor nota tidak dipakai ulang, tamu ditolak, modal tampil). Total 51 test lolos.
- [x] ✅ Task 12.5 - Dokumentasi dan verifikasi `[Mudah]` (Selesai)
  - Catatan: `README.md`, `AGENTS.md`; `php artisan migrate`, `php artisan view:cache`, dan `php artisan test` (51 passed) berhasil.


