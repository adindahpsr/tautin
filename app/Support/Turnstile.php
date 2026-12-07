<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Pembungkus verifikasi Cloudflare Turnstile.
 *
 * Sengaja dibuat OPSIONAL: bila site_key / secret_key belum diisi di .env,
 * Widget tidak dirender dan verifikasi dilewati. Ini supaya aplikasi tetap
 * bisa dijalankan & dites di lokal tanpa kredensial pihak ketiga.
 */
class Turnstile
{
    /**
     * Apakah proteksi Turnstile aktif (kredensial sudah dikonfigurasi).
     */
    public static function isEnabled(): bool
    {
        return filled(config('services.turnstile.site_key'))
            && filled(config('services.turnstile.secret_key'));
    }

    /**
     * Verifikasi token yang dikirim browser ke server Cloudflare.
     *
     * @param  string|null  $token  Nilai field 'cf-turnstile-response'.
     * @param  string  $ip  IP pengirim (opsional, membantu Cloudflare menilai).
     */
    public static function passes(?string $token, string $ip = ''): bool
    {
        // Dinonaktifkan -> tidak ada yang perlu diverifikasi.
        if (! static::isEnabled()) {
            return true;
        }

        // Widget aktif tapi token kosong -> pasti bot atau form dimanipulasi.
        if (blank($token)) {
            return false;
        }

        try {
            $response = Http::timeout((int) config('services.turnstile.timeout', 5))
                ->asForm()
                ->post((string) config('services.turnstile.verify_url'), [
                    'secret' => config('services.turnstile.secret_key'),
                    'response' => $token,
                    'remoteip' => $ip,
                ]);

            return $response->successful() && $response->json('success') === true;
        } catch (\Throwable $e) {
            // Fail-closed: jangan buka pendaftaran hanya karena Turnstile tidak bisa dihubungi.
            Log::error('Gagal menghubungi layanan Turnstile: ' . $e->getMessage());

            return false;
        }
    }
}
