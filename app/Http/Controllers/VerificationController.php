<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class VerificationController extends Controller
{
    /**
     * Halaman "menunggu verifikasi email".
     *
     * Sengaja PUBLIK (tanpa middleware auth) karena jadi tujuan redirect baik
     * untuk pendaftaran email baru maupun email yang sudah terdaftar. Kalau
     * dipaksa login, kedua kasus akan mendarat di URL berbeda dan existence
     * email bisa ditebak. Tombol kirim ulang hanya ditampilkan bila pengunjung
     * memang sedang login sebagai akun yang belum terverifikasi.
     */
    public function notice()
    {
        $user = Auth::user();

        if ($user && $user->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        return view('auth.verify-email', [
            'user' => $user,
            'canResend' => $user !== null,
        ]);
    }

    /**
     * Proses konfirmasi email dari tautan bertanda tangan di email.
     *
     * Route ini memakai middleware 'signed' (cek tanda tangan URL) dan
     * 'throttle' (batasi percobaan tebak hash), keduanya dipasang di routes/web.php.
     */
    public function verify(Request $request, $id, $hash)
    {
        $user = User::find($id);

        // hash_equals mencegah timing attack saat membandingkan hash email.
        if (! $user
            || ! Auth::user()->is($user)
            || ! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            throw ValidationException::withMessages([
                'email' => 'Link verifikasi tidak valid atau sudah kadaluwarsa. Silakan minta email verifikasi yang baru.',
            ]);
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard')
                ->with('info', 'Email kamu sudah terverifikasi sebelumnya.');
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return redirect()->route('dashboard')
            ->with('success', 'Email berhasil diverifikasi! Sekarang kamu sudah bisa membuat tautan pintar.');
    }

    /**
     * Kirim ulang email verifikasi (dibatasi 2x per menit lewat middleware).
     */
    public function resend()
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        $user->sendEmailVerificationNotification();

        return back()->with('success', 'Permintaan pengiriman email verifikasi telah diproses. Periksa inbox dan folder spam.');
    }
}
