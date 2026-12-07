<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

/**
 * Tandai email pengguna sebagai terverifikasi tanpa lewat email.
 *
 * Ini PENTING untuk pengembangan: kalau MAIL_MAILER=log atau SMTP belum
 * dikonfigurasi, email verifikasi tidak pernah sampai dan akun terkunci dari
 * halaman generator tautan. Perintah ini adalah jalan pintas untuk dev.
 *
 * Sengaja DIBATASI hanya di lingkungan local/testing agar tidak bisa dipakai
 * untuk melewati verifikasi di server produksi.
 */
class VerifyUserEmail extends Command
{
    protected $signature = 'user:verify-email {email : Alamat email yang akan diverifikasi}';

    protected $description = 'Tandai email pengguna sebagai terverifikasi secara manual (hanya local/testing)';

    public function handle(): int
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->error('Perintah ini hanya boleh dipakai di lingkungan local/testing.');
            $this->error('Di produksi, verifikasi harus lewat tautan di email.');

            return self::FAILURE;
        }

        $email = (string) $this->argument('email');
        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("Pengguna dengan email '{$email}' tidak ditemukan.");

            return self::FAILURE;
        }

        if ($user->hasVerifiedEmail()) {
            $this->warn("Email '{$email}' sudah terverifikasi sebelumnya.");

            return self::SUCCESS;
        }

        $user->markEmailAsVerified();
        $this->info("Email '{$email}' berhasil ditandai sebagai terverifikasi.");
        $this->line('Sekarang akun tersebut bisa membuat tautan pintar.');

        return self::SUCCESS;
    }
}
