<?php

namespace Tests\Feature;

use App\Mail\LinkExpiredMail;
use App\Models\ShortLink;
use App\Models\User;
use App\Notifications\EmailAlreadyInUseNotification;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\VerifyEmailNotification;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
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

    public function test_privacy_page_is_public_and_describes_data_retention(): void
    {
        $this->get('/privacy')
            ->assertOk()
            ->assertSee('90 hari')
            ->assertSee('Hapus data');
    }

    public function test_footer_section_links_target_homepage_sections(): void
    {
        $this->get('/privacy')
            ->assertOk()
            ->assertSee(route('home').'#faq', false)
            ->assertSee(route('home').'#solusi-lengkap', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('id="faq"', false)
            ->assertSee('id="solusi-lengkap"', false);
    }

    public function test_user_menu_only_contains_profile_management_link(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $user->is_admin = true;
        $user->save();

        $html = $this->actingAs($user)->get('/')->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, 'class="dropdown-item'));
        $this->assertStringContainsString('Kelola Profil & Sandi', $html);
        $this->assertStringContainsString('Buat Tautan', $html);
        $this->assertStringContainsString('Dasbor', $html);
        $this->assertStringContainsString('Admin', $html);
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

        $this->get('/profile?section=delete')->assertRedirect('/login');

        $response = $this->post('/login', [
            'email' => 'test@taut.in',
            'password' => 'secret1234',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_generator_renders_styled_duration_choices(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)->get('/short-links')
            ->assertOk()
            ->assertSee('duration-dropdown')
            ->assertSee('name="duration" id="duration" value="permanent"', false)
            ->assertSee('Kustom Waktu');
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
        $response->assertJsonPath('link', url('/google-search'));

        $this->assertDatabaseHas('short_links', [
            'user_id' => $user->id,
            'code' => 'google-search',
            'is_one_time' => false,
        ]);
        $this->get('/google-search')->assertRedirect('https://google.com');
        $this->assertNotSame('127.0.0.1', ShortLink::where('code', 'google-search')->value('creator_ip'));
    }

    public function test_custom_short_codes_cannot_shadow_application_pages(): void
    {
        $user = User::factory()->create();

        foreach (['dashboard', 'login', 'forgot-password'] as $code) {
            $this->actingAs($user)->postJson('/generate-shorten-link', [
                'input' => 'https://google.com',
                'custom_code' => $code,
                'duration' => 'permanent',
            ])->assertStatus(422)->assertJsonValidationErrors('custom_code');
        }
    }

    public function test_custom_expiry_uses_submitted_timezone_and_rejects_past_times(): void
    {
        config(['app.user_timezone' => 'Asia/Jakarta']);
        $this->travelTo(Carbon::parse('2026-12-22 08:00:00', 'UTC'));

        $user = User::factory()->create();
        $userTimezone = 'America/Los_Angeles';
        $localExpiry = '2026-12-22T01:30';

        $this->actingAs($user)->postJson('/generate-shorten-link', [
            'input' => 'https://google.com',
            'custom_code' => 'wib-expiry-test',
            'duration' => 'custom',
            'custom_expired_at' => $localExpiry,
            'timezone' => $userTimezone,
        ])->assertOk();

        $link = ShortLink::where('code', 'wib-expiry-test')->firstOrFail();
        $expectedExpiry = Carbon::parse($localExpiry, $userTimezone)->utc();

        $this->assertTrue($link->expired_at->equalTo($expectedExpiry));
        $this->assertSame($userTimezone, $link->timezone);
        $this->assertFalse($link->isExpired());

        $pastExpiry = Carbon::parse('2026-12-21 23:30:00', $userTimezone)->format('Y-m-d\TH:i');

        $this->actingAs($user)->postJson('/generate-shorten-link', [
            'input' => 'https://google.com',
            'custom_code' => 'past-wib-expiry',
            'duration' => 'custom',
            'custom_expired_at' => $pastExpiry,
            'timezone' => $userTimezone,
        ])->assertUnprocessable()->assertJsonValidationErrors('custom_expired_at');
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

    public function test_expiration_command_emails_the_owner_once_after_link_expires(): void
    {
        Mail::fake();

        $user = User::factory()->create(['email' => 'expiry-owner@example.com']);
        $link = ShortLink::create([
            'user_id' => $user->id,
            'encrypted_link' => encrypt('https://expired-destination.example'),
            'code' => 'expired-notice-test',
            'creator_ip' => '127.0.0.1',
            'expired_at' => now()->subMinute(),
        ]);

        $this->artisan('links:check-expired')->assertExitCode(0);

        Mail::assertSent(LinkExpiredMail::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });
        $this->assertTrue($link->fresh()->is_expired);
        $this->assertNotNull($link->fresh()->expired_email_sent_at);

        $this->artisan('links:check-expired')->assertExitCode(0);
        Mail::assertSentCount(1);
    }

    public function test_expired_email_uses_the_shared_mail_layout(): void
    {
        $user = User::factory()->create(['name' => 'Ayu']);
        $link = ShortLink::create([
            'user_id' => $user->id,
            'encrypted_link' => encrypt('https://expired-destination.example'),
            'code' => 'shared-email-layout',
            'creator_ip' => '127.0.0.1',
            'hits' => 12,
            'scans' => 3,
            'expired_at' => now()->subMinute(),
        ]);

        $html = (new LinkExpiredMail($link, 'Masa aktif berakhir.'))->render();

        $this->assertStringContainsString('Tautanmu sudah tidak aktif', $html);
        $this->assertStringContainsString('Masa aktif berakhir.', $html);
        $this->assertMatchesRegularExpression('/Regards,<br>\s*taut\.in/', $html);
        $this->assertStringContainsString('Total klik</td>', $html);
        $this->assertStringContainsString('>12</td>', $html);
        $this->assertStringContainsString('Scan QR Code</td>', $html);
        $this->assertStringContainsString('>3</td>', $html);
        $this->assertStringContainsString('background-color:#fef3c7', $html);
        $this->assertStringContainsString('Buka dasbor analitik', $html);
        $this->assertStringContainsString('border-top:4px solid #2563eb', $html);
        $this->assertStringContainsString('taut.in</div>', $html);
        $this->assertStringNotContainsString('linear-gradient', $html);
    }

    public function test_account_notifications_use_the_shared_branded_email_layout(): void
    {
        $user = User::factory()->create(['name' => 'Ayu']);
        $notifications = [
            (new VerifyEmailNotification)->toMail($user),
            (new ResetPasswordNotification('test-token'))->toMail($user),
            (new EmailAlreadyInUseNotification)->toMail($user),
        ];

        foreach ($notifications as $notification) {
            $html = view($notification->view['html'], $notification->viewData)->render();

            $this->assertStringContainsString('border-top:4px solid #2563eb', $html);
            $this->assertStringContainsString('taut.in</div>', $html);
        }

        $securityNoticeHtml = view(
            $notifications[2]->view['html'],
            $notifications[2]->viewData
        )->render();
        $this->assertMatchesRegularExpression('/Regards,<br>\s*taut\.in/', $securityNoticeHtml);
    }

    public function test_one_time_link_is_rejected_after_first_access(): void
    {
        $user = User::factory()->create();

        ShortLink::create([
            'user_id' => $user->id,
            'encrypted_link' => encrypt('https://single-access.example'),
            'code' => 'atomic-one-time',
            'creator_ip' => '127.0.0.1',
            'hits' => 0,
            'scans' => 0,
            'is_one_time' => true,
        ]);

        $firstResponse = $this->get('/short-link/atomic-one-time');
        $secondResponse = $this->get('/short-link/atomic-one-time');

        $firstResponse->assertRedirect('https://single-access.example');
        $secondResponse->assertStatus(410);

        $link = ShortLink::where('code', 'atomic-one-time')->first();
        $this->assertTrue($link->is_expired);
        $this->assertEquals(1, $link->hits);
        $this->assertDatabaseCount('short_link_visits', 1);
    }

    public function test_private_url_targets_are_rejected(): void
    {
        $user = User::factory()->verified()->create();

        foreach (['http://127.0.0.1/admin', 'http://10.0.0.8/', 'http://[::1]/', 'http://2130706433/'] as $url) {
            $this->actingAs($user)->postJson('/generate-shorten-link', [
                'input' => $url,
                'duration' => 'permanent',
            ])->assertStatus(422)->assertJsonValidationErrors('input');
        }
    }

    public function test_visit_pruning_removes_only_old_records(): void
    {
        $user = User::factory()->create();
        $link = ShortLink::create([
            'user_id' => $user->id,
            'encrypted_link' => encrypt('https://example.com'),
            'code' => 'prune-visits',
            'creator_ip' => '127.0.0.1',
        ]);

        $oldVisit = $link->visits()->create([
            'visit_type' => 'hit',
            'ip_hash' => str_repeat('a', 64),
        ]);
        $oldVisit->created_at = now()->subDays(91);
        $oldVisit->save();

        $link->visits()->create([
            'visit_type' => 'scan',
            'ip_hash' => str_repeat('b', 64),
        ]);

        $this->artisan('visits:prune --days=90')->assertExitCode(0);

        $this->assertDatabaseCount('short_link_visits', 1);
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
        Notification::fake();

        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@example.com',
        ]);

        $profilePage = $this->actingAs($user)->get('/profile');
        $profilePage
            ->assertOk()
            ->assertSeeText('Kelola Profil Akun')
            ->assertDontSeeText('Kembali ke Dasbor');

        preg_match('/<section id="profile-section-password"[^>]*>/', $profilePage->getContent(), $passwordPanel);
        $this->assertSame(1, count($passwordPanel));
        $this->assertStringContainsString('hidden', $passwordPanel[0]);

        $passwordPage = $this->actingAs($user)->get('/profile?section=password');
        $passwordPage->assertOk();

        preg_match('/<section id="profile-section-profile"[^>]*>/', $passwordPage->getContent(), $profilePanel);
        $this->assertSame(1, count($profilePanel));
        $this->assertStringContainsString('hidden', $profilePanel[0]);

        preg_match('/<section id="profile-section-password"[^>]*>/', $passwordPage->getContent(), $passwordPanel);
        $this->assertSame(1, count($passwordPanel));
        $this->assertStringNotContainsString('hidden', $passwordPanel[0]);

        $response = $this->actingAs($user)->put('/profile', [
            'name' => 'Nama Baru',
            'email' => 'baru@example.com',
        ]);

        $response->assertRedirect();
        $this->assertEquals('Nama Baru', $user->fresh()->name);
        $this->assertEquals('baru@example.com', $user->fresh()->email);
        $this->assertNull($user->fresh()->email_verified_at);
        Notification::assertSentTo($user->fresh(), VerifyEmailNotification::class);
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
        $this->assertTrue(Hash::check('password-baru123', $user->fresh()->password));
    }

    public function test_user_can_delete_account_and_owned_link_data(): void
    {
        $user = User::factory()->create(['password' => 'password123']);
        $otherUser = User::factory()->create();

        $ownedLink = ShortLink::create([
            'user_id' => $user->id,
            'encrypted_link' => encrypt('https://owned.example'),
            'code' => 'delete-owned',
            'creator_ip' => '127.0.0.1',
        ]);
        $ownedLink->visits()->create(['visit_type' => 'hit']);
        DB::table('sessions')->insert([
            'id' => 'account-delete-session',
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'test-agent',
            'payload' => 'test-payload',
            'last_activity' => now()->timestamp,
        ]);
        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => 'test-reset-token',
            'created_at' => now(),
        ]);

        $otherLink = ShortLink::create([
            'user_id' => $otherUser->id,
            'encrypted_link' => encrypt('https://other.example'),
            'code' => 'keep-other',
            'creator_ip' => '127.0.0.1',
        ]);

        $this->actingAs($user)->delete('/profile', ['password' => 'password123'])
            ->assertRedirect('/')
            ->assertSessionHas('success');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseMissing('short_links', ['id' => $ownedLink->id]);
        $this->assertDatabaseMissing('short_link_visits', ['short_link_id' => $ownedLink->id]);
        $this->assertDatabaseMissing('sessions', ['id' => 'account-delete-session']);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
        $this->assertDatabaseHas('short_links', ['id' => $otherLink->id]);
    }

    public function test_account_deletion_requires_current_password(): void
    {
        $user = User::factory()->create(['password' => 'password123']);

        $this->actingAs($user)->delete('/profile', ['password' => 'incorrect'])
            ->assertSessionHasErrors('password');

        $this->assertDatabaseHas('users', ['id' => $user->id]);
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
        $successResponse->assertRedirect('/kunci-vault');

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
