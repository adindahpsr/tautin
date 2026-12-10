# taut.in

**taut.in** adalah aplikasi Laravel untuk membuat dan mengelola tautan pendek. Pengguna dapat membuat tautan dengan masa berlaku dan opsi keamanan, lalu memantau interaksinya dari dashboard.

## Fitur

- Registrasi, login, dan pengelolaan profil.
- Tautan permanen, sekali pakai, atau dengan masa berlaku tertentu.
- Kode tautan kustom dan proteksi kata sandi opsional.
- URL tujuan disimpan dalam bentuk terenkripsi.
- QR Code untuk setiap tautan.
- Dashboard untuk melihat klik, pemindaian QR, dan status tautan; data dapat diekspor sebagai CSV.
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

## Konfigurasi email dan proteksi bot

Secara default, `.env.example` menggunakan `MAIL_MAILER=log`, sehingga email tidak benar-benar dikirim. Untuk mengirim email verifikasi atau notifikasi, atur mailer SMTP beserta kredensialnya di `.env`.

Cloudflare Turnstile bersifat opsional. Isi `TURNSTILE_SITE_KEY` dan `TURNSTILE_SECRET_KEY` di `.env` untuk mengaktifkannya; jika dibiarkan kosong, Turnstile tidak digunakan.

## Pengujian

```bash
php artisan test
```

## Catatan keamanan

- Jangan commit `.env` atau kredensial asli. `.env.example` hanya untuk konfigurasi contoh.
- `APP_KEY` digunakan untuk mengenkripsi URL tujuan. Simpan dengan aman dan jangan menggantinya setelah aplikasi menyimpan tautan, karena tautan yang sudah tersimpan mungkin tidak dapat didekripsi lagi.
- Untuk deployment, gunakan `APP_ENV=production` dan `APP_DEBUG=false`, serta isi konfigurasi database dan email produksi.
