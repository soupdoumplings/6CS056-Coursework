<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'a memorable museum passphrase';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_guests_can_view_login_and_registration(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Sign in');
        $this->get(route('register'))->assertOk()->assertSee('Create account');
    }

    public function test_registration_persists_user_hashes_password_and_ignores_supplied_role(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'AUREA Curator',
            'email' => 'CURATOR@Example.com',
            'password' => self::PASSWORD,
            'password_confirmation' => self::PASSWORD,
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('dashboard'));
        $user = User::query()->where('email', 'curator@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertSame(UserRole::Curator->value, $user->role);
        $this->assertTrue(Hash::check(self::PASSWORD, $user->password));
        $this->assertNotSame(self::PASSWORD, $user->password);
    }

    public function test_registration_requires_valid_fields_and_matching_password(): void
    {
        $this->from(route('register'))->post(route('register.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'short',
            'password_confirmation' => 'different',
        ])->assertRedirect(route('register'))->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    public function test_duplicate_email_is_rejected_after_normalization(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Another account',
            'email' => 'EXISTING@Example.com',
            'password' => self::PASSWORD,
            'password_confirmation' => self::PASSWORD,
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 1);
        $this->assertGuest();
    }

    public function test_registration_rejects_passwords_over_bcrypt_byte_limit(): void
    {
        $long = str_repeat('é', 37);

        $this->post(route('register.store'), [
            'name' => 'Curator',
            'email' => 'curator@example.com',
            'password' => $long,
            'password_confirmation' => $long,
        ])->assertSessionHasErrors('password');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_user_can_sign_in_and_remember_the_session(): void
    {
        $user = User::factory()->create([
            'email' => 'curator@example.com',
            'password' => Hash::make(self::PASSWORD),
        ]);

        $this->post(route('login.store'), [
            'email' => 'CURATOR@example.com',
            'password' => self::PASSWORD,
            'remember' => '1',
        ])->assertRedirect(route('dashboard'))
            ->assertCookie(Auth::guard('web')->getRecallerName());

        $this->assertAuthenticatedAs($user);
        $this->assertNotEmpty($user->refresh()->remember_token);
    }

    public function test_invalid_credentials_do_not_authenticate(): void
    {
        $user = User::factory()->create(['password' => Hash::make(self::PASSWORD)]);

        $this->from(route('login'))->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'incorrect password',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'The email or password is incorrect.']);

        $this->assertGuest();
    }

    public function test_failed_sign_in_attempts_are_rate_limited_and_expire(): void
    {
        $user = User::factory()->create(['password' => Hash::make(self::PASSWORD)]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'incorrect',
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => self::PASSWORD,
        ])->assertSessionHasErrors('email');

        $this->assertStringContainsString('Too many sign-in attempts', session('errors')->first('email'));
        $this->assertGuest();

        $this->travel(61)->seconds();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => self::PASSWORD,
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_guests_cannot_access_account_or_admin_pages(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_curator_cannot_access_administration(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('dashboard'))->assertOk()->assertSee('Your private space');
        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_administrator_can_access_protected_admin_area(): void
    {
        $user = User::factory()->create();
        $user->role = UserRole::Administrator->value;
        $user->save();

        $this->actingAs($user)->get(route('dashboard'))->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('The moderation');
    }

    public function test_authenticated_user_is_redirected_away_from_guest_forms(): void
    {
        $this->actingAs(User::factory()->create())->get(route('login'))->assertRedirect(route('dashboard'));
        $this->get(route('register'))->assertRedirect(route('dashboard'));
    }

    public function test_sign_out_requires_post_and_ends_the_session(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get(route('logout'))->assertMethodNotAllowed();
        $this->post(route('logout'))->assertRedirect(route('home'));

        $this->assertGuest();
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_admin_promotion_requires_operator_confirmation(): void
    {
        $user = User::factory()->create();

        $this->artisan('aurea:make-admin', ['email' => $user->email])
            ->expectsConfirmation('Grant administrator access to '.$user->email.'?', 'no')
            ->assertSuccessful();
        $this->assertSame(UserRole::Curator->value, $user->fresh()->role);

        $this->artisan('aurea:make-admin', ['email' => $user->email])
            ->expectsConfirmation('Grant administrator access to '.$user->email.'?', 'yes')
            ->assertSuccessful();
        $this->assertSame(UserRole::Administrator->value, $user->fresh()->role);
    }
}
