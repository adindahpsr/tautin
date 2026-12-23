<?php

namespace Tests\Feature;

use App\Models\ShortLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_guest_is_redirected_from_admin_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_admin_sees_system_metrics_and_recent_activity(): void
    {
        $admin = User::factory()->create();
        $admin->is_admin = true;
        $admin->save();

        $owner = User::factory()->create([
            'name' => 'Pemilik Tautan',
            'email' => 'owner@example.test',
        ]);

        $link = ShortLink::create([
            'user_id' => $owner->id,
            'encrypted_link' => encrypt('https://private-destination.example'),
            'code' => 'popular-link',
            'creator_ip' => '127.0.0.1',
            'hits' => 12,
            'scans' => 3,
        ]);
        $link->visits()->create(['visit_type' => 'hit']);

        ShortLink::create([
            'user_id' => $owner->id,
            'encrypted_link' => encrypt('https://new-no-visit.example'),
            'code' => 'new-no-visit',
            'creator_ip' => '127.0.0.1',
        ]);

        $oldUser = User::factory()->create(['name' => 'Pengguna Lama']);
        $oldUser->created_at = now()->subDays(40);
        $oldUser->save();

        $oldLink = ShortLink::create([
            'user_id' => $oldUser->id,
            'encrypted_link' => encrypt('https://old-destination.example'),
            'code' => 'old-link',
            'creator_ip' => '127.0.0.1',
        ]);
        $oldLink->created_at = now()->subDays(40);
        $oldLink->save();
        $oldVisit = $oldLink->visits()->create(['visit_type' => 'hit']);
        $oldVisit->created_at = now()->subDays(40);
        $oldVisit->save();

        $this->actingAs($admin)->get('/admin?period=7d')
            ->assertOk()
            ->assertSee('Dasbor Admin')
            ->assertSee('7 hari terakhir')
            ->assertSee('popular-link')
            ->assertSee('new-no-visit')
            ->assertDontSee('Antrean menunggu')
            ->assertDontSee('Antrean gagal')
            ->assertSee('Pemilik Tautan')
            ->assertSee('owner@example.test')
            ->assertDontSee('old-link')
            ->assertDontSee('Pengguna Lama')
            ->assertDontSee('private-destination.example');
    }

    public function test_admin_role_can_be_granted_and_revoked_from_console(): void
    {
        $user = User::factory()->create(['email' => 'operator@example.test']);

        $this->artisan('admin:role', [
            'email' => 'OPERATOR@example.test',
            'action' => 'grant',
        ])->assertExitCode(0);

        $this->assertTrue($user->fresh()->isAdmin());

        $this->artisan('admin:role', [
            'email' => 'operator@example.test',
            'action' => 'revoke',
        ])->assertExitCode(0);

        $this->assertFalse($user->fresh()->isAdmin());
    }
}
