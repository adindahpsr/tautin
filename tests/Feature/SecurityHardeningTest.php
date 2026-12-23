<?php

namespace Tests\Feature;

use App\Models\ShortLink;
use App\Models\User;
use App\Notifications\EmailAlreadyInUseNotification;
use App\Notifications\VerifyEmailNotification;
use App\Support\Turnstile;
use Illuminate\Auth\Events\Verified;
use Illuminate\Cache\RateLimiter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

/**
 * Pengujian untuk tiga perbaikan keamanan yang baru diterapkan:
 *   1. Rate limit password tautan
 *   2. Verifikasi email + throttle + anti-bot pendaftaran
 *   3. Anti enumerasi email
 */
class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_fails_closed_when_turnstile_rejects_token(): void
    {
        config([
            'services.turnstile.site_key' => 'site-key',
            'services.turnstile.secret_key' => 'secret-key',
        ]);
        Http::fake([
            'challenges.cloudflare.com/*' => Http::response(['success' => false], 200),
        ]);

        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'turnstile-failed@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'cf-turnstile-response' => 'invalid-token',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('users', ['email' => 'turnstile-failed@example.com']);
    }

    public function test_registration_fails_closed_when_turnstile_service_is_unavailable(): void
    {
        config([
            'services.turnstile.site_key' => 'site-key',
            'services.turnstile.secret_key' => 'secret-key',
        ]);
        Http::fake(function () {
            throw new \RuntimeException('Turnstile unavailable');
        });

        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'turnstile-outage@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'cf-turnstile-response' => 'some-token',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('users', ['email' => 'turnstile-outage@example.com']);
    }

    public function test_security_headers_are_added_to_http_responses(): void
    {
        $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    // ==========================================================
    // 1. RATE LIMIT PASSWORD TAUTAN
    // ==========================================================

    /**
     * Percobaan password tautan yang salah harus dihentikan setelah 5x.
     * Inilah celah yang sebelumnya membiarkan 300x percobaan tanpa diblokir.
     */
    public function test_link_password_is_rate_limited_after_failed_attempts(): void
    {
        $user = User::factory()->create();
        ShortLink::create([
            'user_id' => $user->id,
            'encrypted_link' => encrypt('https://vault.example'),
            'password' => Hash::make('rahasia123'),
            'code' => 'rate-limited-link',
            'creator_ip' => '127.0.0.1',
        ]);

        // 5x salah -> semuanya ditolak, belum dikunci.
        for ($i = 1; $i <= 5; $i++) {
            $this->post('/short-link/rate-limited-link/verify', ['password' => 'salah'.$i])
                ->assertSessionHasErrors('password');
        }

        // Percobaan ke-6: middleware throttle global (10/menit) juga aktif,
        // tapi terutama limiter per-kode akan menahan.
        $response = $this->post('/short-link/rate-limited-link/verify', ['password' => 'salah6']);

        // Tetap ditolak, dan pesan kali ini menyebut pemangkasan sementara.
        $response->assertSessionHasErrors('password');
        $this->assertStringContainsString(
            'terkunci',
            session('errors')->first('password'),
            'Pesan error harus menyebut tautan terkunci sementara.'
        );

        // Bahkan password yang BENAR sekarang ditolak karena limiter aktif.
        $this->post('/short-link/rate-limited-link/verify', ['password' => 'rahasia123'])
            ->assertSessionHasErrors('password');
    }

    /**
     * Setelah 5x gagal lalu limiter kedaluwarsa, password benar harus diterima.
     * Memastikan limiter benar-benar pakai RateLimiter (bukan sekadar hitung token).
     */
    public function test_link_password_lockout_expires_and_correct_password_works(): void
    {
        $user = User::factory()->create();
        ShortLink::create([
            'user_id' => $user->id,
            'encrypted_link' => encrypt('https://vault.example'),
            'password' => Hash::make('rahasia123'),
            'code' => 'unlock-link',
            'creator_ip' => '127.0.0.1',
        ]);

        for ($i = 1; $i <= 6; $i++) {
            $this->post('/short-link/unlock-link/verify', ['password' => 'salah']);
        }

        // Bersihkan limiter seperti bila 5 menit sudah lewat.
        $this->app->make(RateLimiter::class)->clear(
            'linkpw:'.ShortLink::where('code', 'unlock-link')->first()->id.':127.0.0.1'
        );

        $this->post('/short-link/unlock-link/verify', ['password' => 'rahasia123'])
            ->assertRedirect('/unlock-link');

        $this->get('/short-link/unlock-link')->assertRedirect('https://vault.example');
    }

    /**
     * Password benar harus mengosongkan riwayat kegagalan (retry yang adil).
     */
    public function test_correct_link_password_clears_failed_attempts(): void
    {
        $user = User::factory()->create();
        ShortLink::create([
            'user_id' => $user->id,
            'encrypted_link' => encrypt('https://vault.example'),
            'password' => Hash::make('rahasia123'),
            'code' => 'retry-fair-link',
            'creator_ip' => '127.0.0.1',
        ]);

        for ($i = 1; $i <= 4; $i++) {
            $this->post('/short-link/retry-fair-link/verify', ['password' => 'salah']);
        }

        // Percobaan ke-5 memakai password benar -> sukses & counter direset.
        $this->post('/short-link/retry-fair-link/verify', ['password' => 'rahasia123'])
            ->assertRedirect('/retry-fair-link');

        // peaking: setelah reset, 4x salah lagi masih boleh (terus dipotong sebelum 5).
        for ($i = 1; $i <= 4; $i++) {
            $this->post('/short-link/retry-fair-link/verify', ['password' => 'salah'.$i])
                ->assertSessionHasErrors('password');
        }
    }

    /**
     * Unlock hanya berlaku sekali: akses kedua meminta password lagi.
     * Mencegah tautan tetap terbuka selama seluruh session di komputer bersama.
     */
    public function test_link_unlock_is_single_use(): void
    {
        $user = User::factory()->create();
        ShortLink::create([
            'user_id' => $user->id,
            'encrypted_link' => encrypt('https://vault.example'),
            'password' => Hash::make('rahasia123'),
            'code' => 'single-use-link',
            'creator_ip' => '127.0.0.1',
        ]);

        $this->post('/short-link/single-use-link/verify', ['password' => 'rahasia123']);

        // Akses pertama setelah unlock -> boleh.
        $this->get('/short-link/single-use-link')->assertRedirect('https://vault.example');

        // Akses kedua -> minta password lagi (bukan langsung tembus).
        $this->get('/short-link/single-use-link')
            ->assertStatus(200)
            ->assertSee('Tautan Dilindungi Sandi');
    }

    /**
     * Password tautan minimal 6 karakter.
     */
    public function test_link_password_requires_minimum_six_characters(): void
    {
        $user = User::factory()->verified()->create();

        // 4 karakter (dulu diperbolehkan) -> ditolak.
        $this->actingAs($user)->postJson('/generate-shorten-link', [
            'input' => 'https://example.com',
            'duration' => 'permanent',
            'password' => 'abcd',
            'password_confirmation' => 'abcd',
        ])->assertStatus(422)->assertJsonValidationErrors('password');

        $this->assertDatabaseMissing('short_links', ['user_id' => $user->id]);

        // 6 karakter -> diterima.
        $this->actingAs($user)->postJson('/generate-shorten-link', [
            'input' => 'https://example.com',
            'duration' => 'permanent',
            'password' => 'abcdef',
            'password_confirmation' => 'abcdef',
        ])->assertStatus(200);
    }

    /**
     * Konfirmasi password tautan wajib cocok (mencegah tautan terkunci selamanya).
     */
    public function test_link_password_requires_matching_confirmation(): void
    {
        $user = User::factory()->verified()->create();

        $this->actingAs($user)->postJson('/generate-shorten-link', [
            'input' => 'https://example.com',
            'duration' => 'permanent',
            'password' => 'rahasia123',
            'password_confirmation' => 'berbeda123',
        ])->assertStatus(422)->assertJsonValidationErrors('password');

        $this->assertDatabaseMissing('short_links', ['user_id' => $user->id]);
    }

    // ==========================================================
    // 2. VERIFIKASI EMAIL
    // ==========================================================

    /**
     * Akun belum verifikasi tidak bisa membuka generator tautan.
     * Inilah pengaman utama anti email-bombing.
     */
    public function test_unverified_user_cannot_access_link_generator(): void
    {
        $user = User::factory()->unverified()->create();

        // Halaman web -> diarahkan ke halaman verifikasi.
        $this->actingAs($user)->get('/short-links')->assertRedirect('/cek-email');

        // Panggilan JSON -> 403 (middleware 'verified' menolak).
        $this->actingAs($user)->postJson('/generate-shorten-link', [
            'input' => 'https://example.com',
            'duration' => 'permanent',
        ])->assertStatus(403);

        $this->assertDatabaseMissing('short_links', ['user_id' => $user->id]);
    }

    /**
     * Akun belum verifikasi tidak bisa membuat tautan lewat API.
     */
    public function test_unverified_user_cannot_create_link_via_api(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->postJson('/generate-shorten-link', [
            'input' => 'https://example.com',
            'duration' => 'permanent',
        ])->assertStatus(403);
    }

    /**
     * Email bombing ditutup: hanya akun terverifikasi bisa membuat tautan
     * yang memicu notifikasi ke email pihak lain.
     */
    public function test_unverified_user_cannot_trigger_expiry_email(): void
    {
        Mail::fake();
        Event::fake([Verified::class]);

        $attacker = User::factory()->unverified()->create(['email' => 'KORBAN@example.com']);
        $victim = User::factory()->create(['email' => 'korban-asli@example.com']);

        $this->actingAs($attacker)->postJson('/generate-shorten-link', [
            'input' => 'https://spam.example',
            'duration' => '1h',
        ])->assertStatus(403);

        $this->artisan('links:check-expired')->assertExitCode(0);

        Mail::assertNothingSent();
    }

    /**
     * Klik link verifikasi resmi akan menandai email sebagai terverifikasi.
     */
    public function test_email_can_be_verified_via_signed_url(): void
    {
        Event::fake([Verified::class]);

        $user = User::factory()->unverified()->create(['email' => 'verif-test@example.com']);

        $url = URL::temporarySignedRoute('verification.verify', now()->addHour(), [
            'id' => $user->id,
            'hash' => sha1($user->email),
        ]);

        $this->actingAs($user)->get($url)->assertRedirect('/dashboard');

        $this->assertNotNull($user->fresh()->email_verified_at);
        Event::assertDispatched(Verified::class);
    }

    public function test_signed_verification_url_cannot_verify_another_account(): void
    {
        $owner = User::factory()->unverified()->create();
        $otherUser = User::factory()->unverified()->create();

        $url = URL::temporarySignedRoute('verification.verify', now()->addHour(), [
            'id' => $owner->id,
            'hash' => sha1($owner->email),
        ]);

        $this->actingAs($otherUser)->get($url)->assertSessionHasErrors('email');
        $this->assertNull($owner->fresh()->email_verified_at);
    }

    /**
     * Hash verifikasi yang salah harus ditolak.
     */
    public function test_verification_rejects_wrong_hash(): void
    {
        $user = User::factory()->unverified()->create();

        $url = URL::temporarySignedRoute('verification.verify', now()->addHour(), [
            'id' => $user->id,
            'hash' => 'hash-palsu',
        ]);

        $this->actingAs($user)->get($url)->assertSessionHasErrors('email');
        $this->assertNull($user->fresh()->email_verified_at);
    }

    /**
     * Tautan verifikasi yang sudah kedaluwarsa ditolak oleh middleware 'signed'.
     */
    public function test_verification_rejects_expired_signature(): void
    {
        $user = User::factory()->unverified()->create();

        $url = URL::temporarySignedRoute('verification.verify', now()->subHour(), [
            'id' => $user->id,
            'hash' => sha1($user->email),
        ]);

        $this->actingAs($user)->get($url)->assertStatus(403);
        $this->assertNull($user->fresh()->email_verified_at);
    }

    /**
     * Notifikasi verifikasi yang dikirim memakai class Bahasa Indonesia.
     */
    public function test_register_sends_localized_verification_notification(): void
    {
        Notification::fake();

        $this->post('/register', [
            'name' => 'Siti',
            'email' => 'siti@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        Notification::assertSentTo(
            User::where('email', 'siti@example.com')->first(),
            VerifyEmailNotification::class
        );
    }

    /**
     * Notifikasi verifikasi memakai route bertanda tangan 'verification.verify'.
     */
    public function test_verification_notification_uses_signed_url(): void
    {
        Notification::fake();

        $user = User::factory()->unverified()->create();
        $user->sendEmailVerificationNotification();

        $notification = Notification::sent($user, VerifyEmailNotification::class)->first();

        $this->assertNotNull($notification);

        // verificationUrl() protected, jadi diambil lewat reflection.
        $method = new \ReflectionMethod($notification, 'verificationUrl');
        $method->setAccessible(true);
        $url = (string) $method->invoke($notification, $user);

        // URL verifikasi harus signed (middleware 'signed' akan memvalidasinya).
        $this->assertTrue(
            URL::hasValidSignature(Request::create($url)),
            'URL verifikasi harus bertanda tangan yang valid.'
        );
        $this->assertStringContainsString('/email/verify/', $url);
    }

    /**
     * Sudah verifikasi tidak bisa meminta email verifikasi lagi.
     */
    public function test_verified_user_cannot_resend_verification(): void
    {
        Notification::fake();
        $user = User::factory()->verified()->create();

        $this->actingAs($user)->post('/email/verification-notification')->assertRedirect('/dashboard');
        Notification::assertNothingSent();
    }

    // ==========================================================
    // 3. THROTTLE + ANTI-BOT + ANTI ENUMERASI
    // ==========================================================

    /**
     * Pendaftaran dibatasi per IP (middleware throttle:5,1).
     */
    public function test_registration_is_rate_limited(): void
    {
        $statuses = [];

        for ($i = 0; $i < 8; $i++) {
            $statuses[] = $this->post('/register', [
                'name' => 'User '.$i,
                'email' => "user{$i}@example.com",
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])->status();
        }

        $this->assertContains(429, $statuses, 'Pendaftaran harus diblokir dengan 429 setelah melewati batas.');

        // Catatan: RateLimiter Laravel 12 mengizinkan maxAttempts + 1 request
        // sebelum diblokir, jadi 5,1 -> maksimal 6 request lolos.
        $succeeded = count(array_filter($statuses, fn ($s) => $s === 302));
        $this->assertLessThanOrEqual(6, $succeeded, 'Terlalu banyak pendaftaran lolos dari rate limit.');
    }

    /**
     * Login dibatasi global per IP (10/menit), menutup celah rotasi email.
     */
    public function test_login_is_rate_limited_per_ip(): void
    {
        $statuses = [];

        // Email berbeda-beda pada IP yang sama: dulu tidak pernah kena limit.
        for ($i = 0; $i < 14; $i++) {
            $statuses[] = $this->post('/login', [
                'email' => "rotasi{$i}@example.com",
                'password' => 'salah',
            ])->status();
        }

        $this->assertContains(429, $statuses, 'Login harus diblokir per IP walau email dirotasi.');
    }

    /**
     * Honeypot: field 'website' terisi -> pendaftaran ditolak.
     */
    public function test_honeypot_blocks_bot_registration(): void
    {
        Mail::fake();

        $this->post('/register', [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'website' => 'https://spam.example',
        ]);

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'bot@example.com']);
    }

    /**
     * Halaman cek email harus bisa diakses tamu (dipakai dua kasus pendaftaran).
     */
    public function test_verification_notice_page_is_public(): void
    {
        $this->get('/cek-email')->assertOk()->assertSee('Verifikasi Alamat Email');
    }

    /**
     * Akun terverifikasi yang membuka halaman cek email langsung ke dasbor.
     */
    public function test_verified_user_redirected_away_from_notice_page(): void
    {
        $user = User::factory()->verified()->create();
        $this->actingAs($user)->get('/cek-email')->assertRedirect('/dashboard');
    }

    /**
     * Anti enumerasi: email baru dan email terdaftar dapat BALASAN IDENTIK.
     */
    public function test_registration_response_does_not_reveal_email_existence(): void
    {
        Notification::fake();

        $existing = User::factory()->verified()->create(['email' => 'sudah-terdaftar@example.com']);

        // --- Kasus 1: email BELUM terdaftar ---
        $newResponse = $this->post('/register', [
            'name' => 'Calon',
            'email' => 'belum-terdaftar@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $newLocation = $newResponse->headers->get('Location');
        $newMessage = session('status');
        $newKeys = array_keys(session('flash') ?? []);

        Auth::logout();
        Notification::fake(); // bersihkan jejak

        // --- Kasus 2: email SUDAH terdaftar ---
        $existingResponse = $this->post('/register', [
            'name' => 'Calon',
            'email' => 'sudah-terdaftar@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $existingLocation = $existingResponse->headers->get('Location');
        $existingMessage = session('status');
        $existingKeys = array_keys(session('flash') ?? []);

        // Status, tujuan, kunci flash, dan isi pesan semuanya sama.
        $this->assertEquals($newResponse->status(), $existingResponse->status());
        $this->assertEquals(
            $newLocation,
            $existingLocation,
            'Tujuan redirect harus identik agar email tidak bisa ditebak.'
        );
        $this->assertEquals($newKeys, $existingKeys, 'Kunci flash harus identik.');
        $this->assertNotNull($newMessage, 'Pesan netral harus selalu dikirim.');
        $this->assertEquals(
            $newMessage,
            $existingMessage,
            'Pesan harus identik (anti enumerasi).'
        );

        // Tidak ada kata yang membocorkan keberadaan email.
        foreach (['sudah terdaftar', 'sudah ada', 'already taken', 'taken', 'gagal'] as $leak) {
            $this->assertStringNotContainsStringIgnoringCase(
                $leak,
                (string) $newMessage,
                'Pesan membocorkan keberadaan email.'
            );
        }

        // Tidak ada akun kedua yang dibuat untuk email yang sudah terdaftar.
        $this->assertEquals(1, User::where('email', 'sudah-terdaftar@example.com')->count());

        // Pemilik akun yang sah diberi tahu ada percobaan pendaftaran.
        Notification::assertSentTo($existing, EmailAlreadyInUseNotification::class);
    }

    /**
     * Email dengan huruf besar dianggap sama (normalisasi), tetap anti enumerasi.
     */
    public function test_email_lookup_is_case_insensitive(): void
    {
        Notification::fake();
        User::factory()->verified()->create(['email' => 'besar@example.com']);

        $this->post('/register', [
            'name' => 'Duplikat',
            'email' => 'BESAR@EXAMPLE.COM',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertEquals(1, User::where('email', 'besar@example.com')->count());
    }

    /**
     * Turnstile dilewati bila kredensial kosong (dev tetap bisa jalan).
     */
    public function test_turnstile_is_optional_when_not_configured(): void
    {
        config(['services.turnstile.site_key' => null, 'services.turnstile.secret_key' => null]);

        $this->assertFalse(Turnstile::isEnabled());
        $this->assertTrue(Turnstile::passes(null));
    }

    /**
     * Turnstile aktif: token kosong harus gagal.
     */
    public function test_turnstile_rejects_empty_token_when_enabled(): void
    {
        config([
            'services.turnstile.site_key' => 'site-key-palsu',
            'services.turnstile.secret_key' => 'secret-palsu',
        ]);

        $this->assertTrue(Turnstile::isEnabled());
        $this->assertFalse(Turnstile::passes(null, '127.0.0.1'));
    }

    /**
     * Widget Turnstile hanya dirender bila kredensial terisi.
     */
    public function test_turnstile_widget_only_renders_when_configured(): void
    {
        config(['services.turnstile.site_key' => null, 'services.turnstile.secret_key' => null]);
        $this->get('/register')
            ->assertOk()
            ->assertDontSee('cf-turnstile', false);

        config(['services.turnstile.site_key' => 'site-key-palsu', 'services.turnstile.secret_key' => 'secret-palsu']);
        $this->get('/register')
            ->assertOk()
            ->assertSee('cf-turnstile', false);
    }

    /**
     * Banner verifikasi muncul di halaman untuk akun yang belum verifikasi.
     */
    public function test_verification_banner_shows_for_unverified_user(): void
    {
        $unverified = User::factory()->unverified()->create();
        $this->actingAs($unverified)->get('/dashboard')
            ->assertOk()
            ->assertSee('Verifikasi sekarang');

        $verified = User::factory()->verified()->create();
        $this->actingAs($verified)->get('/dashboard')
            ->assertOk()
            ->assertDontSee('Verifikasi sekarang');
    }
}
