<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_and_authenticates_a_member_with_a_hashed_password(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Avery Member',
            'email' => 'avery@example.com',
            'phone' => '07700900123',
            'password' => 'FitZone123',
            'password_confirmation' => 'FitZone123',
            'terms' => '1',
            'role' => 'admin',
        ]);

        $user = User::query()->where('email', 'avery@example.com')->firstOrFail();

        $response->assertRedirect(route('member.dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame('member', $user->role);
        $this->assertNotSame('FitZone123', $user->password);
        $this->assertTrue(Hash::check('FitZone123', $user->password));
        $this->assertDatabaseHas('users', ['email' => 'avery@example.com', 'phone' => '07700900123', 'role' => 'member']);
    }

    public function test_registration_rejects_an_existing_email(): void
    {
        User::factory()->create(['email' => 'avery@example.com']);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Avery Member',
            'email' => 'avery@example.com',
            'phone' => '07700900123',
            'password' => 'FitZone123',
            'password_confirmation' => 'FitZone123',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_rejects_an_invalid_email(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Avery Member',
            'email' => 'not-an-email',
            'phone' => '07700900123',
            'password' => 'FitZone123',
            'password_confirmation' => 'FitZone123',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_rejects_mismatched_passwords(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Avery Member',
            'email' => 'avery@example.com',
            'phone' => '07700900123',
            'password' => 'FitZone123',
            'password_confirmation' => 'Different123',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_rejects_an_empty_form(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), []);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['name', 'email', 'phone', 'password', 'terms']);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_login_accepts_valid_credentials_and_remembers_the_user(): void
    {
        $user = User::factory()->create(['email' => 'member@example.com', 'password' => 'FitZone123']);

        $response = $this->post(route('login.store'), [
            'email' => 'member@example.com',
            'password' => 'FitZone123',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('member.dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->remember_token);
    }

    public function test_login_rejects_incorrect_credentials(): void
    {
        User::factory()->create(['email' => 'member@example.com', 'password' => 'FitZone123']);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'member@example.com',
            'password' => 'WrongPassword123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_logout_clears_the_authenticated_session(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_member_dashboard_redirects_guests_to_login(): void
    {
        $this->get(route('member.dashboard'))->assertRedirect(route('login'));
    }

    public function test_admin_dashboard_redirects_guests_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_member_cannot_access_the_admin_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_access_the_admin_dashboard_placeholder_route(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]))
            ->get(route('admin.dashboard'))
            ->assertNoContent();
    }

    public function test_member_can_access_the_member_dashboard_placeholder_route(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_MEMBER]))
            ->get(route('member.dashboard'))
            ->assertNoContent();
    }

    public function test_admin_cannot_access_member_only_routes(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]))
            ->get(route('member.dashboard'))
            ->assertForbidden();
    }

    public function test_logout_prevents_reaccessing_a_protected_route(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_MEMBER]);
        $this->actingAs($user)->post(route('logout'))->assertRedirect(route('login'));

        $this->get(route('member.dashboard'))->assertRedirect(route('login'));
    }

    public function test_admin_login_redirects_to_the_admin_dashboard(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'FitZone123',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->post(route('login.store'), [
            'email' => 'admin@example.com',
            'password' => 'FitZone123',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_member_login_uses_the_member_dashboard_after_an_admin_route_was_requested(): void
    {
        $user = User::factory()->create([
            'email' => 'member@example.com',
            'password' => 'FitZone123',
            'role' => User::ROLE_MEMBER,
        ]);
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'FitZone123',
        ])->assertRedirect(route('member.dashboard'));
    }

    public function test_password_reset_link_uses_the_broker_without_exposing_the_token(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'member@example.com']);

        $response = $this->post(route('password.email'), ['email' => $user->email]);

        $response->assertRedirect();
        $response->assertSessionHas('status');
        Notification::assertSentTo($user, ResetPassword::class);
        $this->assertStringNotContainsString('token=', $response->getContent());
    }

    public function test_password_reset_changes_the_password_and_invalidates_the_token(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'member@example.com']);
        $this->post(route('password.email'), ['email' => $user->email]);
        $token = null;

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token): bool {
            $token = $notification->token;

            return true;
        });

        $response = $this->post(route('password.store'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NewFitZone456',
            'password_confirmation' => 'NewFitZone456',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('NewFitZone456', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    }
}
