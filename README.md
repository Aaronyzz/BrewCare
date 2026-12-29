# BrewCare – Sistem Informasi Pemeliharaan Mesin Kopi

Aplikasi web Capstone Project Kelompok Potong Lembu (Universitas Internasional Batam). Dibangun dengan Laravel 11, SQLite untuk localhost, Tailwind CSS, dan Chart.js. Semua data pelanggan, mesin, dan riwayat servis adalah data simulasi.

## Menjalankan di laptop Windows

**1. Siapkan PHP (sekali saja).** Pilih salah satu:

- **Cara A – PHP portabel (disarankan).** Buka https://windows.php.net/download/, cari PHP 8.3 atau 8.4 bagian **VS16/VS17 x64 Non Thread Safe**, lalu klik **Zip**. Ekstrak isinya ke folder `php` di dalam folder aplikasi ini, sehingga ada file `brewcare\php\php.exe`. Kalau nanti muncul pesan error soal VCRUNTIME atau MSVCP, pasang *Microsoft Visual C++ Redistributable x64* dari situs Microsoft.
- **Cara B – Laragon atau XAMPP** yang sudah memakai PHP 8.2 ke atas. Pastikan perintah `php -v` bisa dijalankan dari Command Prompt.

**2. Pasang dependensi (jika kode diambil dari GitHub).** Folder `vendor` dan berkas `.env` tidak disimpan di repository. Di folder aplikasi, jalankan:

```
composer install
copy .env.example .env
php artisan key:generate
```

**3. Jalankan aplikasi.** Klik dua kali `start.bat`. Saat pertama kali, skrip membuat database dan data simulasi (sekitar 10 detik), lalu browser membuka http://localhost:8000. Biarkan jendela hitam tetap terbuka selama aplikasi dipakai.

**4. Masuk** dengan salah satu akun berikut. Kata sandi semuanya `password`.

| Peran | Email |
| --- | --- |
| Admin | admin@brewcare.test |
| Manajer | manajer@brewcare.test |
| Teknisi | teknisi1@brewcare.test sampai teknisi4@brewcare.test |
| Pelanggan | pelanggan1@brewcare.test sampai pelanggan10@brewcare.test |

Untuk mengembalikan data ke kondisi awal, jalankan `reset-data.bat`.

Di macOS atau Linux: pasang PHP 8.2+ (macOS: `brew install php`), lalu jalankan `./start.sh`.

## Alur demo yang disarankan

1. **Pelanggan** (pelanggan1) membuka *Ajukan servis*, memilih mesin, dan menulis keluhan.
2. **Admin** membuka tiket baru tersebut dan menugaskan teknisi (misalnya Rizky Pratama = teknisi1).
3. **Teknisi** (teknisi1) membuka tiket, menekan *Mulai dikerjakan*, lalu mengisi laporan kerja, checklist, suku cadang, dan foto, kemudian menutup tiket.
4. **Pelanggan** menerima notifikasi dan bisa mengunduh laporan servis PDF.
5. **Admin** membuka *Jadwal preventif* dan menugaskan perawatan yang akan jatuh tempo.
6. **Manajer** melihat dashboard (MTTR, MTBF, PM compliance, tren tiket, kerusakan, suku cadang, kinerja teknisi) dan mengunduh laporan PDF dari menu *Laporan*.

## Modul

| Modul | Lokasi di aplikasi |
| --- | --- |
| Login dan hak akses per peran | Halaman masuk; menu menyesuaikan peran |
| Data pelanggan dan lokasi | Pelanggan |
| Data mesin, tipe, dan garansi | Mesin, Tipe mesin |
| Tiket servis korektif | Tiket servis |
| Jadwal perawatan preventif otomatis | Jadwal preventif |
| Laporan kerja teknisi dan suku cadang | Halaman tiket (peran teknisi), Suku cadang |
| Notifikasi pengingat | Ikon lonceng; email ditulis ke `storage/logs/laravel.log` |
| Laporan PDF | Tombol *Unduh laporan PDF* di tiket dan menu Laporan |
| Dashboard analytics | Dashboard (admin dan manajer) |

## Cara indikator dihitung

- **MTTR** = total waktu perbaikan (mulai dikerjakan sampai selesai) ÷ jumlah perbaikan korektif yang selesai dalam periode.
- **MTBF** = total hari operasi semua mesin dalam periode ÷ jumlah kerusakan (tiket korektif) dalam periode.
- **PM compliance** = jadwal preventif yang selesai paling lambat pada tanggal jatuh tempo ÷ seluruh jadwal yang jatuh tempo dalam periode.

Kode perhitungannya ada di `app/Services/Kpi.php`.

## Penjadwal

Jadwal preventif berikutnya dibuat dari tanggal perawatan terakhir ditambah interval tipe mesin (`app/Services/PmScheduler.php`). Penjadwal dijalankan setiap kali `start.bat` dibuka dan bisa dijalankan manual dari tombol *Jalankan penjadwal*. Di server, cukup jalankan `php artisan schedule:work` (atau cron `php artisan schedule:run`), dan penjadwal berjalan setiap hari pukul 06.00.

## Pindah ke AWS (RDS MySQL)

Ubah `.env` di server:

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda
DB_CONNECTION=mysql
DB_HOST=<endpoint RDS>
DB_PORT=3306
DB_DATABASE=brewcare
DB_USERNAME=<user>
DB_PASSWORD=<password>
FILESYSTEM_DISK=s3
SESSION_DRIVER=database
```

Lalu jalankan `php artisan migrate --force` (tambahkan `--seed` jika ingin data simulasi). Untuk foto di S3, pasang paket `league/flysystem-aws-s3-v3` dan arahkan disk `public` ke S3.

## Struktur kode utama

```
app/Http/Controllers   Logika tiap halaman
app/Services           Kpi (indikator), PmScheduler (jadwal), Notifier (notifikasi)
app/Models             Customer, Machine, MachineType, Ticket, MaintenanceSchedule, WorkReport, SparePart
database/migrations    Skema tabel
database/seeders       Data simulasi
resources/views        Tampilan Blade
```
