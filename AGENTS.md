# AGENTS.md

## Current state
- Aplikasi NotaSteam sudah diimplementasikan di Laravel 9 + Blade + Bootstrap 5.3.3 CDN. Halaman login, dashboard Kasir/Owner, alur transaksi (pilih motor → pembayaran → lunas → nota), transaksi tersimpan, laporan pendapatan, master jenis motor/layanan, dan akun Owner tersedia.
- Dokumentasi produk ada di `agent/`: `agent/prd.md`, `agent/design.md`, `agent/task-instruction.md`. Tasklist dan catatan progres ada di `agent/tasklist.md`. Jangan menganggap `agent/readme.md` sebagai sumber; file itu menyebut struktur `.agents/` dan Dockerfile yang tidak dipakai.
- Database pengembangan MySQL `NotaSteam` sudah dimigrasi dan di-seed. Jangan jalankan `migrate:fresh` tanpa konfirmasi karena akan menghapus data transaksi.

## Deployment (XAMPP/Windows)
- Apache menyajikan aplikasi langsung dari `C:\xampp\htdocs\NotaSteam` melalui `http://localhost/NotaSteam/public`. Tidak ada salinan pengembangan terpisah; perubahan kode dilakukan di repo ini.
- Setelah mengubah kode, jalankan `php artisan optimize:clear` (dan `php artisan view:cache` bila perlu). Jangan menimpa `.env`, `storage/`, `vendor/`, atau `node_modules/`.

## Before implementing features
- Baca `agent/prd.md`, `agent/design.md`, dan `agent/tasklist.md` terlebih dahulu. UI dan pesan menggunakan Bahasa Indonesia.
- Setelah menyelesaikan task/grup, perbarui `agent/tasklist.md`: tandai `[x] ✅`, catat file yang diubah, dan hitung ulang `Progress: N%`.
- Ambiguitas PRD yang sudah diputuskan: satu layanan per jenis motor; laporan pendapatan hanya Owner; duplikat plat hanya diblokir saat transaksi aktif (`menunggu_pembayaran`/`menunggu_verifikasi`); status `menunggu_pembayaran`, `menunggu_verifikasi`, `lunas`; metode `tunai`/`digital`; transaksi lunas dapat dihapus Owner dari Laporan Pendapatan dengan soft delete.
- KF-10, realtime, notifikasi suara, fitur berbagi, serta cleanup/scheduler otomatis belum diimplementasikan karena tidak dirinci di PRD.

## Commands and environment
- Dev: `php artisan serve`. Aset: `npm run dev` atau `npm run watch` (Laravel Mix mengompilasi `resources/js/app.js` dan `resources/css/app.css` ke `public/`).
- Build produksi: `npm run production`.
- Test: `php artisan test` atau `vendor/bin/phpunit`. `phpunit.xml` memakai SQLite in-memory, jadi test tidak mengubah database MySQL lokal.
- `webpack` dipin ke `5.99.9` di `package.json`; jangan naikkan tanpa menguji Mix 6.
- Bila perlu verifikasi data lewat CLI di PowerShell, buat file PHP sementara di `C:\Users\riyan\AppData\Local\Temp\opencode\`; quoting `php artisan tinker --execute` bermasalah.

## Auth/data notes
- Login memakai `username` + `password` (bukan email). Kolom `users`: `username`, `nama_lengkap`, `peran` (`owner`/`kasir`), ditambah kolom bawaan `name`/`email` yang dipertahankan.
- Route web ada di `routes/web.php`: grup `kasir.*` dengan middleware `auth,role:kasir` dan `owner.*` dengan `auth,role:owner`. `RouteServiceProvider::HOME` diarahkan ke `/`, lalu `/` redirect sesuai peran.
- Middleware peran: `app/Http/Middleware/EnsureRole.php`, didaftarkan sebagai alias `role`.
- Throttle login: 5 percobaan/menit per username+IP melalui `LoginRequest` dan `RateLimiter`; session diregenerasi setelah login.
- Nama tabel singular: `jenis_motor`, `layanan`, `transaksi`. Model sudah menetapkan `$table` masing-masing.
- Nomor nota dibuat oleh `Transaksi::generateNoNota()` dengan format `NS-YYYYMMDD-0001` di dalam DB transaction. Generator memakai `withTrashed()` agar nomor nota transaksi yang sudah di-soft-delete tidak dipakai ulang.

## Domain invariants worth not breaking
- Laporan dan nota hanya memakai transaksi **Lunas**; pembayaran digital/transfer wajib diverifikasi manual oleh Kasir; tidak ada integrasi payment gateway.
- Jenis motor berasal dari master data aktif (satu layanan per jenis motor); plat nomor wajib diisi dan dinormalisasi (`app/Support/PlatNomor.php`).
- Master data tidak dihapus permanen, hanya dinonaktifkan (`is_active`) agar riwayat transaksi tetap utuh.
- Transaksi lunas dapat dihapus Owner dari Laporan Pendapatan dengan soft delete. Laporan, dashboard, dan daftar transaksi otomatis mengecualikan data terhapus; data tetap tersimpan untuk audit.
- Pembayaran tunai wajib nominal ≥ total dan menampilkan kembalian; status Lunas baru ditetapkan setelah pembayaran valid/terverifikasi.
