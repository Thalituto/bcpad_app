<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SuperAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_creates_the_super_admin_account(): void
    {
        $this->artisan('bcpad:superadmin', [
            'email' => 'root@bcpad.test',
            '--name' => 'Root BCPAD',
            '--password' => 'Super-Pass-2026!',
        ])->assertSuccessful();

        $user = User::query()->where('email', 'root@bcpad.test')->sole();

        $this->assertSame('Root BCPAD', $user->name);
        $this->assertSame(User::ROLE_SUPERADMIN, $user->role);
        $this->assertTrue(Hash::check('Super-Pass-2026!', $user->password));
    }

    public function test_command_promotes_an_existing_account_when_no_super_admin_exists(): void
    {
        $user = User::factory()->create(['email' => 'modo@bcpad.test', 'role' => User::ROLE_MODO]);

        $this->artisan('bcpad:superadmin', ['email' => 'modo@bcpad.test'])
            ->assertSuccessful();

        $this->assertSame(User::ROLE_SUPERADMIN, $user->fresh()->role);
    }

    public function test_command_refuses_a_second_super_admin_without_transfer(): void
    {
        $this->artisan('bcpad:superadmin', [
            'email' => 'root@bcpad.test',
            '--name' => 'Root BCPAD',
            '--password' => 'Super-Pass-2026!',
        ])->assertSuccessful();

        $other = User::factory()->create(['email' => 'autre@bcpad.test', 'role' => User::ROLE_ADMIN]);

        $this->artisan('bcpad:superadmin', ['email' => 'autre@bcpad.test'])
            ->assertFailed();

        $this->assertSame(User::ROLE_ADMIN, $other->fresh()->role);

        $this->artisan('bcpad:superadmin', [
            'email' => 'nouveau@bcpad.test',
            '--name' => 'Nouveau Root',
            '--password' => 'Super-Pass-2026!',
        ])->assertFailed();

        $this->assertDatabaseMissing('users', ['email' => 'nouveau@bcpad.test']);
        $this->assertSame(1, User::query()->where('role', User::ROLE_SUPERADMIN)->count());
    }

    public function test_command_transfers_the_super_admin_role(): void
    {
        $this->artisan('bcpad:superadmin', [
            'email' => 'root@bcpad.test',
            '--name' => 'Root BCPAD',
            '--password' => 'Super-Pass-2026!',
        ])->assertSuccessful();

        $oldRoot = User::query()->where('email', 'root@bcpad.test')->sole();
        $newRoot = User::factory()->create(['email' => 'successeur@bcpad.test', 'role' => User::ROLE_ADMIN]);

        $this->artisan('bcpad:superadmin', [
            'email' => 'successeur@bcpad.test',
            '--transfer' => true,
        ])->assertSuccessful();

        $this->assertSame(User::ROLE_ADMIN, $oldRoot->fresh()->role);
        $this->assertSame(User::ROLE_SUPERADMIN, $newRoot->fresh()->role);
        $this->assertSame(1, User::query()->where('role', User::ROLE_SUPERADMIN)->count());
    }

    public function test_command_rejects_an_invalid_email(): void
    {
        $this->artisan('bcpad:superadmin', ['email' => 'pas-un-email'])
            ->assertFailed();

        $this->assertDatabaseCount('users', 0);
    }
}
