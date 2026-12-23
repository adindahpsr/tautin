# taut.in

**taut.in** adalah aplikasi berbasis Laravel untuk membuat dan mengelola tautan pendek. Aplikasi menyediakan pengaturan masa berlaku, proteksi kata sandi, serta dashboard untuk memantau interaksi tautan.

## Fitur

- Registrasi, login, pengelolaan profil, dan penghapusan akun beserta tautan milik pengguna.
- Tautan permanen, sekali pakai, atau dengan masa berlaku tertentu.
- Kode tautan kustom dan proteksi kata sandi opsional.
- URL tujuan disimpan dalam bentuk terenkripsi.
- QR Code untuk setiap tautan.
- Dashboard untuk melihat klik, pemindaian QR, dan status tautan; data dapat diekspor sebagai CSV.
- IP pembuat dan pengunjung disimpan dalam bentuk HMAC, bukan alamat IP mentah; data kunjungan dijadwalkan untuk dihapus setelah 90 hari.
- Notifikasi email saat tautan kedaluwarsa.
- Cloudflare Turnstile opsional untuk proteksi pendaftaran.

## Teknologi

- PHP 8.2+
- Laravel 12
- MySQL (konfigurasi awal pada `.env.example`)
- Node.js dan npm untuk aset frontend

## Menjalankan secara lokal

Pastikan PHP, Composer, Node.js, npm, dan MySQL sudah tersedia.

1. Pasang dependency:

   ```bash
   composer install
   npm install
   ```

2. Buat file konfigurasi lokal. Di PowerShell:

   ```powershell
   Copy-Item .env.example .env
   ```

   Di macOS/Linux, gunakan `cp .env.example .env`.

3. Atur koneksi database di `.env` dan buat database yang sesuai. Nilai awalnya menggunakan database `tautin` dengan pengguna `root`; sesuaikan dengan instalasi lokalmu.

4. Buat application key, jalankan migrasi, dan build aset:

   ```bash
   php artisan key:generate
   php artisan migrate
   npm run build
   ```

5. Jalankan aplikasi:

   ```bash
   composer run dev
   ```

   Aplikasi tersedia di alamat lokal yang ditampilkan oleh Laravel.

## Konfigurasi email dan Turnstile

Secara default, `.env.example` menggunakan `MAIL_MAILER=log`; email hanya dicatat ke log dan tidak dikirim ke alamat tujuan. Untuk mengirim email verifikasi dan notifikasi saat tautan kedaluwarsa, atur mailer SMTP dan kredensialnya di `.env`.

Cloudflare Turnstile bersifat opsional. Isi `TURNSTILE_SITE_KEY` dan `TURNSTILE_SECRET_KEY` di `.env` untuk mengaktifkannya. Jika nilainya kosong, Turnstile tidak digunakan.

Form lupa kata sandi mengirim tautan reset lewat mailer yang sama. Nilai awal `MAIL_MAILER=log` hanya menulis email ke log; untuk email sungguhan, isi SMTP provider di `.env` dengan app password/token yang disimpan privat dan jangan commit kredensial tersebut. Di lokal dengan Mailpit, periksa inbox web Mailpit yang dikonfigurasi.

## Dasbor admin

Setelah migrasi, berikan akses admin ke akun yang sudah terdaftar melalui terminal:

```bash
php artisan admin:role pemilik@example.com grant
```

Cabut akses dengan mengganti `grant` menjadi `revoke`. Akses `/admin` hanya tersedia bagi akun yang memiliki role admin; pendaftaran biasa tidak dapat mengaktifkannya.

Pendaftaran membuat akun dengan status email belum terverifikasi. Dasbor dapat dibuka, tetapi verifikasi email diperlukan sebelum tautan dapat dibuat. Pengiriman email verifikasi memerlukan konfigurasi mail server.

## Pengujian

```bash
php artisan test
```

## Konfigurasi deployment

- Jangan commit `.env` atau kredensial asli. `.env.example` berisi nilai contoh untuk pengembangan lokal.
- `APP_KEY` digunakan untuk mengenkripsi URL tujuan. Pertahankan key yang sama setelah aplikasi menyimpan tautan; menggantinya dapat membuat URL tersimpan tidak dapat didekripsi.
- Untuk deployment, atur `APP_ENV=production`, `APP_DEBUG=false`, serta konfigurasi database dan email sesuai lingkungan.
- Agar notifikasi tautan kedaluwarsa dikirim otomatis, jalankan Laravel scheduler setiap menit di server. Contoh cron:

  ```cron
  * * * * * cd /path/to/tautin-laravel && php artisan schedule:run >> /dev/null 2>&1
  ```
