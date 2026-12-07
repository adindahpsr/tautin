<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShortLinkController;
use App\Http\Controllers\VerificationController;

/*
|--------------------------------------------------------------------------
| Web Routes - taut.in
|--------------------------------------------------------------------------
*/

// Halaman Utama / Landing Page Publik
Route::get('/', function () {
    return view('index');
})->name('home');

// ==========================================
// Rute Tamu / Belum Login (Guest Only)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    // Batas 10 percobaan masuk per menit per IP. Ini lapis pertama;
    // lapis kedua per email+IP ada di AuthController::login().
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

    // Batas 5 pendaftaran per menit per IP untuk menahan abuse & email bombing.
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.post');
});

// ==========================================
// Halaman Verifikasi Email (PUBLIK)
// ==========================================
//
// Sengaja di luar middleware 'auth': halaman ini jadi tujuan redirect untuk
// email BARU maupun email yang sudah terdaftar, sehingga keduanya mendarat di
// URL yang sama dan keberadaannya tidak bisa ditebak dari tujuan redirect.
Route::get('/cek-email', [VerificationController::class, 'notice'])->name('verification.notice');

// ==========================================
// Rute Terotentikasi (Wajib Login)
// ==========================================
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Kirim ulang email verifikasi (dibatasi 2x per menit lewat middleware).
    Route::post('/email/verification-notification', [VerificationController::class, 'resend'])
        ->middleware('throttle:2,1')
        ->name('verification.resend');
    // 'signed' memvalidasi tanda tangan URL, 'throttle' membatasi percobaan tebak hash.
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    // Dasbor Analitik Pengguna
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/export', [DashboardController::class, 'exportCsv'])->name('dashboard.export');
    Route::delete('/dashboard/links/{id}', [DashboardController::class, 'destroy'])->name('dashboard.links.destroy');

    // Pengaturan Profil & Keamanan (Ganti Password)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// ==========================================
// Rute Pembuatan Tautan (Wajib Login)
// ==========================================
Route::middleware('auth')->group(function () {
    // Pembuat Tautan Pintar Terpadu (Unified Smart Link)
    Route::get('/short-links', [ShortLinkController::class, 'index'])->name('shorten.index');
    Route::post('/generate-shorten-link', [ShortLinkController::class, 'store'])
        ->middleware('throttle:60,1')
        ->name('shorten.store');
});

// ==========================================
// Rute Akses Publik (Penerima Tautan & Verifikasi Sandi)
// ==========================================
Route::get('/short-link/{code}', [ShortLinkController::class, 'shortenLink'])->name('shorten.link');

// WAJIB ada rate limit: tanpa ini password tautan bisa ditebak tanpa batas.
// Lapis kedua (per kode+IP) ada di ShortLinkController::verifyPassword().
Route::post('/short-link/{code}/verify', [ShortLinkController::class, 'verifyPassword'])
    ->middleware('throttle:10,1')
    ->name('shorten.verify');

// Pengalihan rute lama ke generator terpadu
Route::get('/one-time-link', function () {
    return redirect()->route('shorten.index');
});
Route::get('/self-destruct', function () {
    return redirect()->route('shorten.index');
});
