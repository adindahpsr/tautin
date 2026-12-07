<?php

namespace Tests\Feature;

use App\Mail\LinkExpiredMail;
use App\Models\ShortLink;
use App\Models\User;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class TautinTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Halaman landing page dapat diakses oleh publik (guest)
     */
    public function test_landing_page_accessible_by_guest(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('taut');
    }

    /**
     * Tamu yang mencoba mengakses dasbor otomatis diarahkan ke login
     */
    public function test_guest_redirected_to_login_when_accessing_dashboard(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    /**
     * Tamu yang mencoba mengakses generator diarahkan ke login
     */
    public function test_guest_redirected_to_login_when_accessing_generator(): void
    {
        $response = $this->get('/short-links');
        $response->assertRedirect('/login');
    }

    /**
     * Pengguna dapat mendaftar akun baru dan diarahkan ke halaman verifikasi email
     */
    public function test_user_can_register(): void
    {
        Notification::fake();

        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        // Tidak lagi ke dashboard: akun baru wajib verifikasi email dulu.
        $response->assertRedirect('/cek-email');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'email_verified_at' => null,
        ]);

        // Email verifikasi otomatis dikirim ke pemilik akun baru.
        Notification::assertSentTo(
            User::where('email', 'budi@example.com')->first(),
            VerifyEmailNotification::class
        );
    }

    /**
     * Pengguna dapat login dengan kredensial yang valid
     */
    public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'email' => 'test@taut.in',
            'password' => bcrypt('secret1234'),
        ]);

        $response = $this->post('/login', [
            'email' => 'test@taut.in',
            'password' => 'secret1234',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Pengguna dapat membuat tautan pintar baru
     */
    public function test_authenticated_user_can_create_short_link(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/generate-shorten-link', [
            'input' => 'https://google.com',
            'custom_code' => 'google-search',
            'duration' => '24h',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['success', 'link', 'code', 'qr_code']);

        $this->assertDatabaseHas('short_links', [
            'user_id' => $user->id,
            'code' => 'google-search',
            'is_one_time' => false,
        ]);
    }

    /**
     * Mengakses tautan via klik biasa menambah hits, via QR code menambah scans
     */
    public function test_accessing_link_tracks_clicks_and_scans(): void
    {
        $user = User::factory()->create();

        $link = ShortLink::create([
            'user_id' => $user->id,
            'encrypted_link' => encrypt('https://example.com'),
            'code' => 'hitscan-test',
            'creator_ip' => '127.0.0.1',
            'hits' => 0,
            'scans' => 0,
            'is_one_time' => false,
        ]);

        // Akses langsung (klik)
        $this->get('/short-link/hitscan-test')
            ->assertRedirect('https://example.com');
        $this->assertEquals(1, $link->fresh()->hits);
        $this->assertEquals(0, $link->fresh()->scans);

        // Akses via QR (?src=qr)
        $this->get('/short-link/hitscan-test?src=qr')
            ->assertRedirect('https://example.com');
        $this->assertEquals(1, $link->fresh()->hits);
        $this->assertEquals(1, $link->fresh()->scans);
    }

    /**
     * Tautan sekali pakai (One-Time) hanya bisa dibuka 1x dan kirim email notifikasi
     */
    public function test_one_time_link_burns_after_first_access_and_sends_email(): void
    {
        Mail::fake();

        $user = User::factory()->create(['email' => 'creator@example.com']);

        $link = ShortLink::create([
            'user_id' => $user->id,
            'encrypted_link' => encrypt('https://secret-domain.com'),
            'code' => 'burn-once',
            'creator_ip' => '127.0.0.1',
            'hits' => 0,
            'scans' => 0,
            'is_one_time' => true,
        ]);

        // Kunjungan pertama: Berhasil diarahkan
        $this->get('/short-link/burn-once')
            ->assertRedirect('https://secret-domain.com');

        $this->assertTrue($link->fresh()->is_expired);
        Mail::assertSent(LinkExpiredMail::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });

        // Kunjungan kedua: Ditolak dengan status 410 (Hangus)
        $response = $this->get('/short-link/burn-once');
        $response->assertStatus(410);
        $response->assertSee('Tautan Telah Hangus');
    }

    /**
     * Proteksi keamanan: Pengguna tidak bisa menghapus tautan milik pengguna lain
     */
    public function test_user_cannot_delete_another_users_link(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $link = ShortLink::create([
            'user_id' => $user1->id,
            'encrypted_link' => encrypt('https://user1.com'),
            'code' => 'user1-link',
            'creator_ip' => '127.0.0.1',
        ]);

        // User 2 mencoba menghapus tautan milik User 1
        $response = $this->actingAs($user2)->delete("/dashboard/links/{$link->id}");
        $response->assertStatus(404);

        $this->assertDatabaseHas('short_links', ['id' => $link->id]);
    }

    /**
     * Pengguna dapat memperbarui nama dan email pada halaman kelola profil
     */
    public function test_user_can_update_profile_info(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@example.com',
        ]);

        $response = $this->actingAs($user)->put('/profile', [
            'name' => 'Nama Baru',
            'email' => 'baru@example.com',
        ]);

        $response->assertRedirect();
        $this->assertEquals('Nama Baru', $user->fresh()->name);
        $this->assertEquals('baru@example.com', $user->fresh()->email);
    }

    /**
     * Pengguna dapat mengubah kata sandi akunnya
     */
    public function test_user_can_update_password(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('password-lama123'),
        ]);

        $response = $this->actingAs($user)->put('/profile/password', [
            'current_password' => 'password-lama123',
            'password' => 'password-baru123',
            'password_confirmation' => 'password-baru123',
        ]);

        $response->assertRedirect();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('password-baru123', $user->fresh()->password));
    }

    /**
     * Tautan berpasword memerlukan verifikasi sandi sebelum diarahkan
     */
    public function test_password_protected_link_requires_password_verification(): void
    {
        $user = User::factory()->create();

        $link = ShortLink::create([
            'user_id' => $user->id,
            'encrypted_link' => encrypt('https://protected-vault.com'),
            'password' => bcrypt('kunci123'),
            'code' => 'kunci-vault',
            'creator_ip' => '127.0.0.1',
        ]);

        // Kunjungan awal harus menampilkan halaman minta sandi
        $response = $this->get('/short-link/kunci-vault');
        $response->assertStatus(200);
        $response->assertSee('Tautan Dilindungi Sandi');

        // Percobaan dengan sandi salah
        $failResponse = $this->post('/short-link/kunci-vault/verify', [
            'password' => 'salah123',
        ]);
        $failResponse->assertSessionHasErrors('password');

        // Percobaan dengan sandi benar -> diarahkan ke link
        $successResponse = $this->post('/short-link/kunci-vault/verify', [
            'password' => 'kunci123',
        ]);
        $successResponse->assertRedirect('/short-link/kunci-vault');

        // Akses setelah terbuka -> redirect ke URL asli
        $redirectResponse = $this->get('/short-link/kunci-vault');
        $redirectResponse->assertRedirect('https://protected-vault.com');
    }

    /**
     * Pengguna dapat mengunduh rekap analitik dalam format file CSV
     */
    public function test_user_can_export_analytics_csv(): void
    {
        $user = User::factory()->create();

        ShortLink::create([
            'user_id' => $user->id,
            'encrypted_link' => encrypt('https://google.com'),
            'code' => 'export-test',
            'creator_ip' => '127.0.0.1',
            'hits' => 5,
            'scans' => 2,
        ]);

        $response = $this->actingAs($user)->get('/dashboard/export');
        $response->assertStatus(200);
        $this->assertTrue(str_contains($response->headers->get('content-type'), 'text/csv'));
    }
}


