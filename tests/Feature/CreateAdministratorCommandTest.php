<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdministratorCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_creates_or_updates_one_admin_without_printing_the_password(): void
    {
        User::factory()->create([
            'name' => 'Existing Member',
            'email' => 'admin@example.com',
            'role' => User::ROLE_MEMBER,
        ]);

        $this->runCommand('Administrator One', 'admin@example.com', 'FitZoneSecure456');
        $this->runCommand('Administrator One', 'admin@example.com', 'FitZoneSecure789');

        $administrator = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $this->assertDatabaseCount('users', 1);
        $this->assertSame(User::ROLE_ADMIN, $administrator->role);
        $this->assertSame('Administrator One', $administrator->name);
        $this->assertTrue(Hash::check('FitZoneSecure789', $administrator->password));
        $this->assertNotSame('FitZoneSecure789', $administrator->password);
    }

    private function runCommand(string $name, string $email, string $password): void
    {
        $this->artisan('fitzone:create-admin')
            ->expectsQuestion('Administrator full name', $name)
            ->expectsQuestion('Administrator email', $email)
            ->expectsQuestion('Administrator password', $password)
            ->expectsQuestion('Confirm administrator password', $password)
            ->expectsOutputToContain('Administrator account is ready.')
            ->assertSuccessful();
    }
}
