<?php

namespace App\Http\Controllers;

use App\Mail\LinkExpiredMail;
use App\Models\ShortLink;
use Carbon\Carbon;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class ShortLinkController extends Controller
{
    private const RESERVED_CODES = [
        'admin',
        'cek-email',
        'dashboard',
        'forgot-password',
        'login',
        'one-time-link',
        'privacy',
        'profile',
        'register',
        'reset-password',
        'self-destruct',
        'short-link',
        'short-links',
    ];

    /**
     * Tampilkan halaman generator tautan pintar (Unified Smart Link)
     */
    public function index()
    {
        return view('short-link');
    }

    /**
     * Proses pembuatan tautan baru dengan enkripsi otomatis, opsi durasi, password & QR Code
     */
    public function store(Request $request)
    {
        if (! Auth::check()) {
            return response()->json([
                'error' => 'Silakan masuk dengan akun Anda terlebih dahulu untuk membuat tautan.',
            ], 401);
        }

        $validated = $request->validate([
            'input' => [
                'required',
                'url',
                'regex:/^https?:\/\//i',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (! $this->isPublicHttpUrl((string) $value)) {
                        $fail('URL tujuan tidak boleh mengarah ke localhost atau jaringan privat.');
                    }
                },
            ],
            'custom_code' => [
                'nullable',
                'regex:/^[a-zA-Z0-9_-]+$/',
                'unique:short_links,code',
                'min:3',
                'max:50',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (in_array(Str::lower((string) $value), self::RESERVED_CODES, true)) {
                        $fail('Nama ini dipakai oleh halaman taut.in. Silakan pilih nama lain.');
                    }
                },
            ],
            'duration' => 'required|in:permanent,one_time,1h,6h,24h,7d,custom',
            'timezone' => ['nullable', 'string', 'timezone'],
            'custom_expired_at' => [
                'nullable',
                'required_if:duration,custom',
                'date',
                function (string $attribute, mixed $value, \Closure $fail) use ($request) {
                    if (blank($value)) {
                        return;
                    }

                    try {
                        $timezone = $request->input('timezone') ?: config('app.user_timezone');
                        $expiration = Carbon::parse($value, $timezone);
                    } catch (\Throwable) {
                        return;
                    }

                    if ($expiration->lessThanOrEqualTo(now())) {
                        $fail('Waktu kedaluwarsa harus melewati waktu saat ini.');
                    }
                },
            ],
            'password' => 'nullable|string|min:6|max:64|confirmed',
        ], [
            'input.required' => 'Tautan asli wajib diisi.',
            'input.url' => 'Format URL tidak valid. Pastikan diawali http:// atau https://.',
            'input.regex' => 'Hanya URL dengan protokol HTTP atau HTTPS yang diperbolehkan.',
            'custom_code.regex' => 'Kustom nama tautan hanya boleh huruf, angka, tanda minus (-), atau garis bawah (_).',
            'custom_code.unique' => 'Nama tautan ini sudah dipakai, silakan pilih nama lain.',
            'custom_code.min' => 'Kustom nama tautan minimal 3 karakter.',
            'custom_code.max' => 'Kustom nama tautan maksimal 50 karakter.',
            'duration.required' => 'Pilih masa aktif tautan.',
            'duration.in' => 'Pilihan masa aktif tidak valid.',
            'timezone.timezone' => 'Zona waktu perangkat tidak valid. Muat ulang halaman dan coba lagi.',
            'custom_expired_at.required_if' => 'Tentukan tanggal dan jam kedaluwarsa tautan.',
            'password.min' => 'Proteksi kata sandi minimal 6 karakter demi keamanan.',
            'password.max' => 'Proteksi kata sandi maksimal 64 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok. Kata sandi tautan tidak dapat dipulihkan jika terlupa.',
        ]);

        $userTimezone = $validated['timezone'] ?? config('app.user_timezone');
        $originalLink = $request->input('input');
        $duration = $request->input('duration');
        $clientIP = substr((string) $this->hashVisitorIp($request->ip()), 0, 45);

        // Tentukan kode unik (slug)
        $shortCode = $request->filled('custom_code')
            ? trim($request->input('custom_code'))
            : $this->generateUniqueCode();

        // URL tautan pendek publik
        $shortenedUrl = route('shorten.link', ['code' => $shortCode]);

        // Pengaturan masa aktif
        $expiredAt = null;
        $isOneTime = false;

        switch ($duration) {
            case 'one_time':
                $isOneTime = true;
                break;
            case '1h':
                $expiredAt = now()->addHour();
                break;
            case '6h':
                $expiredAt = now()->addHours(6);
                break;
            case '24h':
                $expiredAt = now()->addHours(24);
                break;
            case '7d':
                $expiredAt = now()->addDays(7);
                break;
            case 'custom':
                $expiredAt = Carbon::parse(
                    $request->input('custom_expired_at'),
                    $userTimezone
                )->utc();
                break;
            case 'permanent':
            default:
                $expiredAt = null;
                break;
        }

        // Enkripsi otomatis untuk menjaga kerahasiaan URL di database
        $encryptedLink = encrypt($originalLink);

        // Proteksi kata sandi opsional
        $hashedPassword = $request->filled('password')
            ? Hash::make($request->input('password'))
            : null;

        // Pembuatan QR Code otomatis (menyertakan parameter ?src=qr untuk analitik)
        $qrTargetUrl = $shortenedUrl.'?src=qr';
        $qrCodeBase64 = null;

        try {
            $qrResult = Builder::create()
                ->data($qrTargetUrl)
                ->encoding(new Encoding('UTF-8'))
                ->errorCorrectionLevel(new ErrorCorrectionLevelHigh)
                ->size(320)
                ->margin(12)
                ->build();

            $qrCodeBase64 = base64_encode($qrResult->getString());
        } catch (\Throwable $e) {
            Log::warning('Gagal membuat QR Code: '.$e->getMessage());
        }

        $shortLink = ShortLink::create([
            'user_id' => Auth::id(),
            'link' => null, // URL asli tersimpan aman di encrypted_link
            'encrypted_link' => $encryptedLink,
            'password' => $hashedPassword,
            'code' => $shortCode,
            'timezone' => $userTimezone,
            'creator_ip' => $clientIP,
            'hits' => 0,
            'scans' => 0,
            'expired_at' => $expiredAt,
            'is_one_time' => $isOneTime,
            'is_expired' => false,
            'qr_code' => $qrCodeBase64,
        ]);

        return response()->json([
            'success' => 'Tautan pintar berhasil dibuat!',
            'link' => $shortenedUrl,
            'code' => $shortCode,
            'is_one_time' => $isOneTime,
            'is_password_protected' => ! empty($hashedPassword),
            'expired_at' => $expiredAt
                ? $expiredAt->copy()->timezone($userTimezone)->translatedFormat('d M Y, H:i')
                : 'Permanen',
            'qr_code' => $qrCodeBase64 ? 'data:image/png;base64,'.$qrCodeBase64 : null,
        ]);
    }

    /**
     * Mengakses tautan pendek -> deteksi proteksi password, klik/scan, cek kedaluwarsa, & redirect
     */
    public function shortenLink(Request $request, $code)
    {
        $shortLink = ShortLink::with('user')->where('code', $code)->first();

        if (! $shortLink) {
            return response()->view('link-expired', [
                'message' => 'Tautan tidak ditemukan atau mungkin sudah dihapus oleh pemiliknya.',
                'code' => $code,
            ], 404);
        }

        $unlockKey = 'unlocked_link_'.$shortLink->id;

        if ($shortLink->isPasswordProtected() && ! session()->get($unlockKey)) {
            return response()->view('link-password', [
                'shortLink' => $shortLink,
                'code' => $code,
            ]);
        }

        $destinationUrl = null;
        $shouldSendExpirationMail = false;

        DB::transaction(function () use ($shortLink, $request, $unlockKey, &$destinationUrl, &$shouldSendExpirationMail) {
            $lockedLink = ShortLink::with('user')->whereKey($shortLink->id)->lockForUpdate()->first();

            if (! $lockedLink || $lockedLink->isExpired()) {
                if ($lockedLink) {
                    $shouldSendExpirationMail = ! $lockedLink->is_expired;
                    $lockedLink->update(['is_expired' => true]);
                }

                return;
            }

            if ($lockedLink->isPasswordProtected()) {
                $request->session()->forget($unlockKey);
            }

            $isQrScan = $request->query('src') === 'qr';
            if ($isQrScan) {
                $lockedLink->increment('scans');
            } else {
                $lockedLink->increment('hits');
            }

            $lockedLink->visits()->create([
                'visit_type' => $isQrScan ? 'scan' : 'hit',
                'ip_address' => null,
                'ip_hash' => $this->hashVisitorIp($request->ip()),
                'user_agent' => Str::limit((string) $request->userAgent(), 500),
                'referer' => Str::limit((string) $request->headers->get('referer'), 2048),
            ]);

            if ($lockedLink->is_one_time) {
                $lockedLink->update(['is_expired' => true]);
                $shouldSendExpirationMail = true;
            }

            $destinationUrl = $lockedLink->getDestinationUrl();
        });

        if (! $destinationUrl) {
            $stillExists = ShortLink::whereKey($shortLink->id)->exists();

            if ($stillExists) {
                $this->handleExpiration($shortLink, 'Masa aktif tautan telah berakhir.');

                return response()->view('link-expired', [
                    'shortLink' => $shortLink,
                    'message' => 'Tautan ini telah kedaluwarsa dan tidak dapat diakses kembali.',
                    'code' => $code,
                ], 410);
            }

            return response()->view('link-expired', [
                'message' => 'Terjadi kesalahan saat memproses data tautan.',
                'code' => $code,
            ], 500);
        }

        if ($shouldSendExpirationMail) {
            $this->handleExpiration($shortLink->fresh(), 'Tautan sekali pakai (One-Time) telah dibuka oleh pengunjung.');
        }

        return redirect()->away($destinationUrl);
    }

    /**
     * Verifikasi kata sandi tautan yang diproteksi
     *
     * WAJIB dibatasi. Tanpa rate limit di sini, siapa pun bisa menebak
     * password tautan tanpa batas percobaan, sehingga fitur proteksi
     * password jadi tidak berarti.
     *
     * Dilindungi 3 lapis:
     * 1. throttle:10,1 per IP        (middleware di routes/web.php)
     * 2. RateLimiter 5x / 5 menit    (per tautan + per IP, di bawah)
     * 3. Sesi unlock 5 menit, sekali pakai
     */
    public function verifyPassword(Request $request, $code)
    {
        $shortLink = ShortLink::where('code', $code)->firstOrFail();

        $request->validate([
            'password' => 'required|string',
        ], [
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // Kunci throttle digabung dari kode tautan + IP, supaya:
        // - penyerang satu tautan dibatasi (tidak bisa mencoba semua tautan)
        // - satu IP tidak bisa melakukan serangan terdistribusi ke banyak kode
        $throttleKey = 'linkpw:'.$shortLink->id.':'.$request->ip();
        $maxAttempts = 5;
        $decaySeconds = 300;

        if (RateLimiter::tooManyAttempts($throttleKey, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'password' => "Terlalu banyak percobaan salah. Tautan ini terkunci selama $seconds detik lagi untuk mencegah tebakan.",
            ]);
        }

        if (! Hash::check($request->password, (string) $shortLink->password)) {
            RateLimiter::hit($throttleKey, $decaySeconds);

            $remaining = max(0, $maxAttempts - RateLimiter::attempts($throttleKey));

            return back()->withErrors([
                'password' => $remaining > 0 && $remaining <= 3
                    ? "Kata sandi salah. tersisa $remaining percobaan sebelum tautan dikunci sementara."
                    : 'Kata sandi yang Anda masukkan salah. Silakan coba lagi.',
            ]);
        }

        // Berhasil: bersihkan riwayat kegagalan, lalu buka tautan.
        RateLimiter::clear($throttleKey);

        // Unlock berlaku singkat (default 5 menit), bukan sampai session habis.
        // Kalau browser dipakai bersama, link tidak tetap terbuka 2 jam.
        session()->put('unlocked_link_'.$shortLink->id, true, now()->addMinutes(5));

        return redirect()->route('shorten.link', ['code' => $code]);
    }

    /**
     * Helper untuk menandai expired dan mengirimkan email notifikasi ke pemilik
     */
    protected function handleExpiration(ShortLink $shortLink, string $reason)
    {
        if (! $shortLink->is_expired) {
            $shortLink->update(['is_expired' => true]);
        }

        // Kirim email notifikasi ke pemilik tautan jika belum pernah dikirim
        if ($shortLink->user && ! $shortLink->expired_email_sent_at) {
            try {
                Mail::to($shortLink->user->email)->send(new LinkExpiredMail($shortLink, $reason));
                $shortLink->update(['expired_email_sent_at' => now()]);
            } catch (\Throwable $e) {
                Log::error('Gagal mengirim email notifikasi kedaluwarsa: '.$e->getMessage());
            }
        }
    }

    protected function generateUniqueCode(int $attempts = 20): string
    {
        for ($attempt = 0; $attempt < $attempts; $attempt++) {
            $code = Str::lower(Str::random(8));

            if (! in_array($code, self::RESERVED_CODES, true) && ! ShortLink::where('code', $code)->exists()) {
                return $code;
            }
        }

        throw new \RuntimeException('Tidak dapat membuat kode tautan unik. Silakan coba lagi.');
    }

    protected function hashVisitorIp(?string $ip): ?string
    {
        if (! $ip) {
            return null;
        }

        return hash_hmac('sha256', $ip, (string) config('app.key'));
    }

    protected function isPublicHttpUrl(string $url): bool
    {
        $parts = parse_url(trim($url));
        $host = trim(strtolower((string) ($parts['host'] ?? '')), '[]');

        if (! in_array(strtolower((string) ($parts['scheme'] ?? '')), ['http', 'https'], true) || blank($host)) {
            return false;
        }

        if (in_array($host, ['localhost', 'localhost.localdomain'], true) || Str::endsWith($host, '.localhost')) {
            return false;
        }

        if (Str::endsWith($host, ['.local', '.internal'])) {
            return false;
        }

        if (filter_var($host, FILTER_VALIDATE_IP)) {
            if (! filter_var(
                $host,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_IPV4 | FILTER_FLAG_IPV6 | FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
            )) {
                return false;
            }
        } elseif (str_contains($host, ':') || preg_match('/^[0-9.]+$/', $host) || ! str_contains($host, '.')) {
            return false;
        }

        return true;
    }
}
