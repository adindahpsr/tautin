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
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class ShortLinkController extends Controller
{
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
        if (!Auth::check()) {
            return response()->json([
                'error' => 'Silakan masuk dengan akun Anda terlebih dahulu untuk membuat tautan.',
            ], 401);
        }

        $request->validate([
            'input' => [
                'required',
                'url',
                'regex:/^https?:\/\//i',
                'max:2048',
            ],
            'custom_code' => [
                'nullable',
                'regex:/^[a-zA-Z0-9_-]+$/',
                'unique:short_links,code',
                'min:3',
                'max:50',
            ],
            'duration' => 'required|in:permanent,one_time,1h,6h,24h,7d,custom',
            'custom_expired_at' => 'nullable|required_if:duration,custom|date|after:now',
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
            'custom_expired_at.required_if' => 'Tentukan tanggal dan jam kedaluwarsa tautan.',
            'custom_expired_at.after' => 'Waktu kedaluwarsa harus melewati waktu saat ini.',
            'password.min' => 'Proteksi kata sandi minimal 6 karakter demi keamanan.',
            'password.max' => 'Proteksi kata sandi maksimal 64 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok. Tautan bisa terkunci selamanya kalau sandi salah ketik.',
        ]);

        $originalLink = $request->input('input');
        $duration = $request->input('duration');
        $clientIP = $request->ip();

        // Tentukan kode unik (slug)
        $shortCode = $request->filled('custom_code')
            ? trim($request->input('custom_code'))
            : Str::random(6);

        // URL tautan pendek publik
        $shortenedUrl = url('short-link/' . $shortCode);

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
                $expiredAt = Carbon::parse($request->input('custom_expired_at'));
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
        $qrTargetUrl = $shortenedUrl . '?src=qr';
        $qrCodeBase64 = null;

        try {
            $qrResult = Builder::create()
                ->data($qrTargetUrl)
                ->encoding(new Encoding('UTF-8'))
                ->errorCorrectionLevel(new ErrorCorrectionLevelHigh())
                ->size(320)
                ->margin(12)
                ->build();

            $qrCodeBase64 = base64_encode($qrResult->getString());
        } catch (\Throwable $e) {
            Log::warning('Gagal membuat QR Code: ' . $e->getMessage());
        }

        $shortLink = ShortLink::create([
            'user_id' => Auth::id(),
            'link' => null, // URL asli tersimpan aman di encrypted_link
            'encrypted_link' => $encryptedLink,
            'password' => $hashedPassword,
            'code' => $shortCode,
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
            'is_password_protected' => !empty($hashedPassword),
            'expired_at' => $expiredAt ? $expiredAt->translatedFormat('d M Y, H:i') : 'Permanen',
            'qr_code' => $qrCodeBase64 ? 'data:image/png;base64,' . $qrCodeBase64 : null,
        ]);
    }

    /**
     * Mengakses tautan pendek -> deteksi proteksi password, klik/scan, cek kedaluwarsa, & redirect
     */
    public function shortenLink(Request $request, $code)
    {
        $shortLink = ShortLink::with('user')->where('code', $code)->first();

        if (!$shortLink) {
            return response()->view('link-expired', [
                'message' => 'Tautan tidak ditemukan atau mungkin sudah dihapus oleh pemiliknya.',
                'code' => $code,
            ], 404);
        }

        // Cek apakah tautan sudah kedaluwarsa atau sudah hangus
        if ($shortLink->isExpired()) {
            $this->handleExpiration($shortLink, 'Masa aktif tautan telah berakhir.');

            return response()->view('link-expired', [
                'shortLink' => $shortLink,
                'message' => 'Tautan ini telah kedaluwarsa dan tidak dapat diakses kembali.',
                'code' => $code,
            ], 410);
        }

        // Cek apakah tautan diproteksi oleh kata sandi.
        // Sesi unlock punya masa berlaku singkat (lihat verifyPassword),
        // jadi hanya berlaku sekali untuk akses berikutnya.
        $unlockKey = 'unlocked_link_'.$shortLink->id;

        if ($shortLink->isPasswordProtected() && ! session()->get($unlockKey)) {
            return response()->view('link-password', [
                'shortLink' => $shortLink,
                'code' => $code,
            ]);
        }

        // Buka hanya untuk sekali pakai, lalu langsung buang buktinya.
        if ($shortLink->isPasswordProtected()) {
            $request->session()->forget($unlockKey);
        }

        // Deteksi apakah pengunjung membuka via QR scan atau klik langsung
        $isQrScan = $request->query('src') === 'qr';
        if ($isQrScan) {
            $shortLink->increment('scans');
        } else {
            $shortLink->increment('hits');
        }

        // Jika tipe Sekali Pakai (One-Time), langsung tandai hangus setelah dibuka
        if ($shortLink->is_one_time) {
            $this->handleExpiration($shortLink, 'Tautan sekali pakai (One-Time) telah dibuka oleh pengunjung.');
        }

        // Ambil URL tujuan dari data terenkripsi
        $destinationUrl = $shortLink->getDestinationUrl();
        if (!$destinationUrl) {
            return response()->view('link-expired', [
                'message' => 'Terjadi kesalahan saat memproses data tautan.',
                'code' => $code,
            ], 500);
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
        if (!$shortLink->is_expired) {
            $shortLink->update(['is_expired' => true]);
        }

        // Kirim email notifikasi ke pemilik tautan jika belum pernah dikirim
        if ($shortLink->user && !$shortLink->expired_email_sent_at) {
            try {
                Mail::to($shortLink->user->email)->send(new LinkExpiredMail($shortLink, $reason));
                $shortLink->update(['expired_email_sent_at' => now()]);
            } catch (\Throwable $e) {
                Log::error('Gagal mengirim email notifikasi kedaluwarsa: ' . $e->getMessage());
            }
        }
    }
}
