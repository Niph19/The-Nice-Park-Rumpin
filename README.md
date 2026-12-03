# The Nice Park-Rumpin

Aplikasi ticketing online untuk pengunjung The Nice Park-Rumpin, dengan dashboard operasional bagi petugas dan admin. Pengunjung dapat melihat informasi dan produk, memilih tanggal kunjungan, memesan tiket/paket, membayar melalui Midtrans, serta mengunduh e-ticket. Paket sekolah melalui proses persetujuan sebelum pembayaran.

## Daftar isi

- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Persyaratan](#persyaratan)
- [Instalasi lokal](#instalasi-lokal)
- [Konfigurasi Midtrans](#konfigurasi-midtrans)
- [Menjalankan aplikasi](#menjalankan-aplikasi)
- [Peran pengguna](#peran-pengguna)
- [Alur bisnis penting](#alur-bisnis-penting)
- [Pengujian](#pengujian)
- [Struktur proyek](#struktur-proyek)
- [Dokumentasi](#dokumentasi)
- [Keamanan dan batas penggunaan](#keamanan-dan-batas-penggunaan)

## Fitur

### Pengunjung

- Registrasi, satu halaman login untuk semua peran, profil, dan reset password.
- Halaman informasi, katalog tiket/paket, panduan, FAQ, dan kalender kuota.
- Pemesanan tiket umum dan paket rombongan.
- Pengajuan paket sekolah serta pemantauan status dan revisi.
- Pembayaran online melalui Midtrans Snap.
- Riwayat dan detail pesanan, status pembayaran, serta unduhan e-ticket PNG berisi QR.

### Petugas

- Dashboard operasional.
- Pemantauan pesanan dan pembayaran.
- Review pengajuan paket sekolah.
- Verifikasi pembayaran sesuai alur aplikasi.
- Validasi e-ticket dengan token QR hasil scan atau kode booking tercetak; satu kali pada tanggal kunjungan.

### Admin

- Seluruh kemampuan petugas.
- Pengelolaan produk/paket, kuota, hari libur, informasi, FAQ, akun petugas, dan laporan.
- Ekspor laporan PDF.

## Teknologi

- PHP 8.3+ (project dikembangkan dan diverifikasi dengan PHP 8.5).
- Laravel 13.
- MySQL untuk penggunaan aplikasi; SQLite in-memory untuk automated tests.
- Blade, Tailwind CSS 4, Vite 8.
- Midtrans Snap (Sandbox untuk pengembangan).
- Pest 5, PHPUnit, Laravel Pint.
- Queue Laravel untuk notifikasi email.
- `endroid/qr-code` untuk QR e-ticket dan Dompdf untuk PDF.

Versi dependency terpasang dapat diperiksa dengan `composer show` dan `npm list`.

## Persyaratan

- PHP dan Composer sesuai `composer.json`.
- Ekstensi PHP yang diperlukan Laravel dan dependensi, termasuk PDO driver database, GD, dan ekstensi untuk QR/PDF.
- Node.js dan npm untuk asset frontend.
- MySQL untuk pengembangan lokal yang menyerupai konfigurasi target.
- Akun Midtrans Sandbox untuk alur pembayaran.

## Instalasi lokal

1. Clone repository dan masuk ke direktori proyek.
2. Pasang dependency PHP dan JavaScript:

   ```bash
   composer install
   npm install
   ```

3. Siapkan konfigurasi lokal:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Di Windows PowerShell, gunakan `Copy-Item .env.example .env` sebagai pengganti `cp` bila diperlukan.

4. Atur koneksi database di `.env`. Buat database kosong terlebih dahulu, lalu jalankan migrasi:

   ```bash
   php artisan migrate
   ```

   Jangan gunakan database berisi data penting sebagai database testing. Jangan menjalankan `migrate:fresh` pada database lokal yang datanya ingin dipertahankan.

5. Build asset frontend:

   ```bash
   npm run build
   ```

Seeder demo bersifat lokal/testing saja. Setelah database target dipastikan aman:

```bash
php artisan db:seed
```

Seeder membuat akun demo (semua password `password`):

| Peran | Email |
|---|---|
| Admin | `test@example.com` |
| Petugas | `petugas@example.test` |
| Pengunjung | `pengunjung@example.test` |
| Pengunjung kedua | `pengunjung2@example.test` |

Data dan harga produk seeder adalah data demonstrasi, bukan harga bisnis resmi. Jangan gunakan password demo di luar lingkungan lokal.

## Konfigurasi Midtrans

Isi `.env` dengan kredensial Sandbox milik lingkungan pengembangan:

```dotenv
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_SIGNATURE_SECRET_KEY=
```

Gunakan URL notifikasi yang diarahkan ke route `POST /midtrans/notifications` saat menguji webhook melalui lingkungan yang dapat dijangkau Midtrans. Detail endpoint, URL aplikasi, dan kredensial bergantung pada konfigurasi lokal masing-masing. Jangan menaruh kredensial di source code, commit, Blade, atau JavaScript. Produksi belum disiapkan/disetujui.

## Menjalankan aplikasi

Cara sederhana untuk menjalankan server Laravel:

```bash
php artisan serve
```

Di terminal lain, jalankan Vite saat mengembangkan frontend:

```bash
npm run dev
```

Atau gunakan script development Composer yang disediakan project:

```bash
composer run dev
```

Untuk pemrosesan email di lingkungan yang memakai queue database, jalankan worker:

```bash
php artisan queue:work
```

Perintah kedaluwarsa order `orders:expire-unpaid` dijadwalkan setiap menit melalui Laravel Scheduler. Lingkungan yang menjalankan aplikasi harus memanggil scheduler secara berkala, misalnya cron setiap menit atau `php artisan schedule:work` selama pengembangan. Worker dan scheduler produksi belum diverifikasi.

## Peran pengguna

- **Pengunjung anonim:** melihat halaman publik, katalog, panduan, dan kalender.
- **Pengunjung terautentikasi (`pengunjung`):** melakukan pemesanan dan mengakses pesanan, pengajuan, profil, dan e-ticket miliknya.
- **Petugas (`petugas`):** mengelola alur operasional yang diizinkan.
- **Admin (`admin`):** mengelola data master, akun petugas, dan laporan, serta memiliki kemampuan petugas.

Akses dan kepemilikan data ditegakkan di server melalui autentikasi dan middleware role. Jangan mengandalkan pembatasan tampilan sebagai kontrol keamanan.

## Alur bisnis penting

- Total pesanan dihitung di server berdasarkan harga dan kuantitas, lalu disimpan sebagai snapshot.
- Kuota dipesan/dilepas melalui transaksi database untuk mencegah pemesanan berlebih.
- Paket sekolah tidak dapat dibayar sebelum disetujui.
- Status `dibayar` berasal dari verifikasi status Midtrans di server; callback browser saja bukan bukti pembayaran.
- E-ticket diterbitkan setelah pembayaran terverifikasi. Validasi memeriksa token QR atau kode booking, status pembayaran, tanggal kunjungan Asia/Jakarta, dan status penggunaan satu kali.
- Pengunjung hanya dapat melihat data miliknya sendiri.
- Produk yang telah direferensikan oleh transaksi historis dinonaktifkan, bukan dihapus.

## Pengujian

Test suite menggunakan Pest dan database SQLite in-memory yang diatur di `phpunit.xml`; test tidak diarahkan ke database `.env`:

```bash
php artisan test
```

Menjalankan satu file test:

```bash
php artisan test tests/Feature/ManagementETicketValidationTest.php
```

Format PHP yang berubah:

```bash
vendor/bin/pint --dirty --format agent
```

Test browser Playwright tersedia melalui `npm run test:browser`, tetapi memerlukan konfigurasi browser dan server yang sesuai. Perintah test backend tidak menggantikan verifikasi visual browser untuk perubahan UI.

Hasil pemeriksaan suite terakhir saat README ini diperbarui: **197 tests, 196 passed, 1 skipped, 990 assertions**. Ada satu warning yang dilaporkan runner tanpa detail. Jalankan ulang suite pada lingkungan Anda untuk hasil terkini.

## Struktur proyek

```text
app/
  Http/Controllers/   Pengendali request web
  Http/Requests/      Validasi request
  Models/             Model Eloquent dan relasi
  Services/           Logika domain/integrasi pembayaran dan tiket
  Jobs/               Pekerjaan queue
  Console/Commands/   Perintah Artisan
resources/views/      Template Blade
routes/web.php        Route web dan middleware role
routes/console.php    Jadwal perintah console
 database/migrations/ Skema database
 database/seeders/    Data demo lokal/testing
 tests/Feature/       Pengujian alur aplikasi
 tests/Unit/          Pengujian unit
 docs/                PRD, alur, ERD, engineering, frontend, dan handoff
```

## Dokumentasi

- [Konteks proyek](docs/PROJECT-CONTEXT.md)
- [PRD dan business rules](docs/PRD.md)
- [Alur pengguna](docs/USER-FLOW.md)
- [ERD database](docs/DATABASE-ERD.md)
- [Backlog](docs/PRODUCT-BACKLOG.md)
- [Rencana sprint](docs/SPRINT-PLAN.md)
- [Arsitektur](docs/engineering/ARCHITECTURE.md)
- [Keputusan teknis](docs/engineering/TECH-DECISIONS.md)
- [Strategi pengujian](docs/engineering/TEST-STRATEGY.md)
- [Dokumentasi frontend](docs/frontend/)

Dokumen kebutuhan dan keputusan proyek adalah sumber detail bisnis. Beberapa keputusan dalam dokumen masih ditandai proposed/assumption/TBD; README ini tidak mengubah statusnya.

## Keamanan dan batas penggunaan

- Jangan commit `.env`, kredensial, data pribadi, atau kredensial Midtrans.
- Gunakan kredensial Sandbox hanya untuk pengembangan.
- Jangan jalankan test pada database produksi atau database berisi data penting.
- Jangan menjalankan migrasi destruktif tanpa persetujuan eksplisit dan verifikasi target.
- Deployment, konfigurasi email produksi, hosting, serta operasi worker/scheduler produksi belum diverifikasi.
