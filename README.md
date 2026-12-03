# NotaSteam

Aplikasi web operasional pencucian motor **Petrol** untuk mencatat transaksi, memproses pembayaran tunai/digital, menampilkan nota, serta menyusun laporan pendapatan harian.

Dibangun dengan Laravel 9, Blade, dan Bootstrap 5.3.3 (CDN). Antarmuka menggunakan Bahasa Indonesia dan dirancang responsif untuk ponsel maupun desktop.

## Fitur

**Kasir**
- Login dengan username dan password.
- Dashboard antrean transaksi aktif dan transaksi terbaru.
- Input transaksi: pilih jenis motor aktif, isi plat nomor, tarif terisi otomatis.
- Pencegahan plat nomor ganda selama masih ada transaksi aktif.
- Pembayaran tunai dengan validasi nominal dan perhitungan kembalian.
- Pembayaran digital/transfer dengan verifikasi manual oleh Kasir.
- Halaman transaksi lunas dan nota digital yang dapat dicetak.
- Daftar transaksi tersimpan dengan pencarian plat nomor/nomor nota dan pagination.

**Owner**
- Dashboard ringkasan pendapatan hari ini, jumlah kendaraan, tunai, dan digital.
- Laporan pendapatan harian berdasarkan tanggal, hanya dari transaksi **Lunas**, lengkap dengan mode cetak.
- Hapus transaksi lunas dari laporan (soft delete; rekap otomatis dihitung ulang dan data tetap tersimpan untuk audit).
- Kelola master jenis motor dan layanan (tambah, ubah, aktif/nonaktif).
- Akun Owner: ubah nama profil dan keluar dari akun.

## Alur Status Transaksi

```text
menunggu_pembayaran
        │
        ├── Tunai ──────────────────────────► lunas
        │
        └── Digital ─► menunggu_verifikasi ─► lunas
                              (verifikasi manual Kasir)
```

Nota hanya dapat dibuka/dicetak setelah transaksi berstatus **Lunas**.

## Kebutuhan Sistem

- PHP 8.0.2 atau lebih baru dengan ekstensi standar Laravel
- Composer
- Node.js dan npm
- MySQL/MariaDB (XAMPP disarankan untuk pengembangan lokal)

## Instalasi

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database pada `.env`, misalnya:

```env
APP_NAME=NotaSteam
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=NotaSteam
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan:

```bash
php artisan migrate --seed
npm run dev
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Untuk produksi, gunakan `npm run production` dan arahkan document root web server ke folder `public/`.

## Akun Pengembangan

Seeder membuat akun contoh berikut:

| Peran | Username | Password |
|---|---|---|
| Owner | `owner` | `owner123` |
| Kasir | `kasir` | `kasir123` |

> **Penting:** ganti password dan data contoh sebelum digunakan di lingkungan produksi.

Seeder juga membuat empat jenis motor beserta layanan contoh dengan tarif Rp15.000.

## Pengujian

Test menggunakan SQLite in-memory (sudah diatur di `phpunit.xml`):

```bash
php artisan test
```

Mencakup autentikasi dan hak akses peran, pembuatan transaksi, validasi plat, pembayaran tunai/digital, verifikasi, nota, laporan, master data, akun, serta smoke test seluruh halaman.

## Struktur Singkat

```text
app/Http/Controllers/Auth      Login/logout
app/Http/Controllers/Kasir     Dashboard dan transaksi
app/Http/Controllers/Owner     Dashboard, laporan, master data, akun
app/Http/Middleware            EnsureRole
app/Http/Requests              Validasi berbahasa Indonesia
app/Models                     User, JenisMotor, Layanan, Transaksi
app/Support                    PlatNomor, Rupiah
resources/views                Layout, komponen, halaman per peran
tests/Feature                  Test fitur dan smoke test halaman
```

## Catatan Implementasi

- Hanya transaksi **Lunas** yang masuk laporan pendapatan dan dapat mencetak nota.
- Pembayaran digital tidak terhubung ke payment gateway; verifikasi dilakukan manual oleh Kasir.
- Jenis motor yang dinonaktifkan tidak tersedia untuk transaksi baru, tetapi riwayat transaksi lama tetap utuh.
- KF-10, notifikasi suara, realtime, fitur berbagi, dan cleanup/scheduler otomatis tidak diimplementasikan karena tidak dirinci dalam PRD.
- Nomor nota menggunakan format `NS-YYYYMMDD-0001` dan dibuat di dalam transaksi database.
