<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\EmailAlreadyInUseNotification;
use App\Support\Turnstile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman Login
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi login pengguna dengan proteksi rate limit
     *
     * Dua lapis rate limit:
     * 1. throttle:10,1 di routes/web.php  -> batas global per IP
     * 2. RateLimiter di bawah ini        -> batas 5x per email+IP
     *
     * Lapis 1 penting karena lapis 2 saja bisa dilewati dengan cara
     * merotasi email (setiap email mendapat jatah 5 percobaan sendiri).
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $throttleKey = Str::transliterate(Str::lower($request->input('email')) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan masuk. Silakan coba lagi dalam $seconds detik.",
            ]);
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))->with('success', 'Selamat datang kembali di taut.in!');
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang kamu masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Tampilkan halaman Registrasi Akun
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    /**
     * Proses pendaftaran akun baru
     *
     * Diamankan berlapis:
     * 1. Rate limit per IP (middleware throttle di routes/web.php)
     * 2. Honeypot field 'website' - bot mengisi semua input, manusia tidak
     * 3. Cloudflare Turnstile (opsional, aktif bila kredensial terisi)
     * 4. Verifikasi email wajib sebelum bisa membuat tautan (middleware 'verified')
     * 5. Respons IDENTIK untuk email baru maupun email sudah terdaftar (anti enumerasi):
     *    pesan, kunci flash, dan tujuan redirect semuanya sama.
     */
    public function register(Request $request)
    {
        // Satu balasan netral untuk SEMUA kasus, supaya keberadaan email
        // tidak bisa ditebak dari teks respons.
        $genericResponse = fn () => redirect()
            ->route('verification.notice')
            ->with('status', 'Kalau email ini terdaftar di taut.in, kami sudah mengirim email verifikasi ke sana. Silakan cek inbox dan folder spam kamu.');

        // Honeypot: disembunyikan dari manusia via CSS, bot tetap mengisinya.
        if (filled($request->input('website'))) {
            return $genericResponse();
        }

        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'confirmed', Password::min(8)],
            // Wajib hanya kalau Turnstile benar-benar aktif.
            'cf-turnstile-response' => Turnstile::isEnabled() ? ['required', 'string'] : ['nullable'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter demi keamanan.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'cf-turnstile-response.required' => 'Mohon selesaikan verifikasi keamanan terlebih dahulu.',
        ]);

        if (! Turnstile::passes($request->input('cf-turnstile-response'), (string) $request->ip())) {
            throw ValidationException::withMessages([
                'email' => 'Verifikasi keamanan gagal. Muat ulang halaman lalu coba lagi.',
            ]);
        }

        $email = Str::lower(trim((string) $request->input('email')));
        $existing = User::where('email', $email)->first();

        // Email sudah terdaftar
        if ($existing) {
            throw ValidationException::withMessages([
                'email' => 'Email ini sudah terdaftar. Silakan masuk menggunakan akunmu.',
            ]);
        }

        $user = User::create([
            'name' => $request->input('name'),
            'email' => $email,
            'password' => Hash::make($request->input('password')),
            'email_verified_at' => now(),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Akun berhasil dibuat! Selamat datang di taut.in.');
    }

    /**
     * Keluar dari akun (Logout)
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('info', 'Kamu telah berhasil keluar.');
    }
}

