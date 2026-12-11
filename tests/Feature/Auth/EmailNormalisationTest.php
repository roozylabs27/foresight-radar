<?php

namespace Tests\Feature\Auth;

use App\Models\Tenant;
use App\Models\TenantInvitation;
use App\Models\User;
use App\Services\TenantInvitationService;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Ramsey\Uuid\Uuid;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Emails are stored and looked up trimmed and in lower case, so nothing depends on a case-insensitive
 * database collation. The test database (SQLite) compares case-sensitively, like Postgres.
 */
class EmailNormalisationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_email_is_stored_trimmed_and_lower_case(): void
    {
        $user = User::factory()->create(['email' => '  Andi.Pratama@Acme.TEST ']);

        $this->assertSame('andi.pratama@acme.test', $user->fresh()->email);
    }

    public function test_login_matches_the_account_whatever_the_case_typed(): void
    {
        User::factory()->create(['email' => 'andi@acme.test']);

        $this->post('/login', ['email' => ' Andi@ACME.test', 'password' => 'password']);

        $this->assertAuthenticated();
    }

    public function test_a_reset_link_is_sent_whatever_the_case_typed(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'andi@acme.test']);

        $this->post('/forgot-password', ['email' => 'ANDI@acme.test']);

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_an_admin_cannot_create_a_second_account_that_differs_only_in_case(): void
    {
        $create = Permission::create(['name' => 'create-user', 'uuid' => Uuid::uuid4(), 'guard_name' => 'web', 'category' => 'user', 'description' => 'create-user']);
        $admin = User::factory()->create();
        $admin->assignRole(Role::create(['name' => 'admin', 'uuid' => Uuid::uuid4(), 'guard_name' => 'web', 'display_name' => 'Admin'])->givePermissionTo($create));
        $staff = Role::create(['name' => 'staff', 'uuid' => Uuid::uuid4(), 'guard_name' => 'web', 'display_name' => 'Staff']);
        User::factory()->create(['email' => 'andi@acme.test']);

        $this->actingAs($admin)->postJson('/user-management/user', [
            'type' => 'create',
            'name' => 'Andi Kedua',
            'email' => 'Andi@Acme.test',
            'password' => 'Password123!',
            'role_id' => $staff->id,
        ])->assertUnprocessable()->assertJsonValidationErrors('email');

        $this->assertSame(1, User::where('email', 'andi@acme.test')->count());
    }

    public function test_an_invitation_sees_an_existing_account_spelled_in_another_case(): void
    {
        $tenant = Tenant::create(['name' => 'Acme Corporation', 'slug' => 'acme', 'status' => 'active', 'max_users' => 15]);
        User::factory()->create(['email' => 'Old.Member@Acme.test']);
        $invitation = TenantInvitation::create([
            'tenant_id' => $tenant->id,
            'email' => 'OLD.member@acme.test',
            'role' => 'bod',
            'token' => hash('sha256', 'raw-token'),
            'expires_at' => now()->addDay(),
        ]);

        $this->assertSame('old.member@acme.test', $invitation->email);
        [$state] = app(TenantInvitationService::class)->resolve($invitation->id, 'raw-token');
        $this->assertSame(TenantInvitationService::ACCOUNT_EXISTS, $state);
    }
}
