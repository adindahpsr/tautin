<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_link_request_is_generic_and_notifies_existing_account(): void
    {
        Notification::fake();

        $user = User::factory()->create(['email' => 'reset@example.test']);

        $knownResponse = $this->post('/forgot-password', ['email' => $user->email]);
        $knownResponse->assertRedirect()->assertSessionHas('status');
        $knownStatus = session('status');
        Notification::assertSentTo($user, ResetPasswordNotification::class);

        $unknownResponse = $this->post('/forgot-password', ['email' => 'missing@example.test']);
        $unknownResponse->assertRedirect()->assertSessionHas('status', $knownStatus);
    }

    public function test_token_from_reset_notification_can_reset_password(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertRedirect()
            ->assertSessionHas('status');

        $notification = Notification::sent($user, ResetPasswordNotification::class)->first();
        $this->assertNotNull($notification);

        $this->post('/reset-password', [
            'token' => $notification->token,
            'email' => $user->email,
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertRedirect('/login')->assertSessionHas('status');

        $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
    }

    public function test_password_can_be_reset_with_valid_token_and_other_sessions_are_removed(): void
    {
        Event::fake([PasswordReset::class]);

        $user = User::factory()->create(['password' => 'old-password']);
        $token = Password::createToken($user);

        DB::table('sessions')->insert([
            'id' => 'reset-user-session',
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'test-agent',
            'payload' => 'test-payload',
            'last_activity' => now()->timestamp,
        ]);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertRedirect('/login')->assertSessionHas('status');

        $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
        $this->assertDatabaseMissing('sessions', ['id' => 'reset-user-session']);
        Event::assertDispatched(PasswordReset::class);
    }

    public function test_password_reset_rejects_invalid_token(): void
    {
        $user = User::factory()->create(['password' => 'old-password']);

        $this->post('/reset-password', [
            'token' => 'invalid-token',
            'email' => $user->email,
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('old-password', $user->fresh()->password));
    }

    public function test_reset_link_page_is_available_from_login(): void
    {
        $this->get('/login')->assertOk()->assertSee(route('password.request'));
        $this->get('/forgot-password')->assertOk()->assertSee('Lupa Kata Sandi');
    }
}
