<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class SocialLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
            'services.facebook.client_id' => null,
            'services.facebook.client_secret' => null,
        ]);
    }

    private function configure(string $provider): void
    {
        config([
            "services.{$provider}.client_id" => 'test-client-id',
            "services.{$provider}.client_secret" => 'test-client-secret',
            "services.{$provider}.redirect" => "/auth/{$provider}/callback",
        ]);
    }

    private function mockSocialUser(string $provider, array $attributes): void
    {
        $socialUser = (new SocialiteUser())->setRaw($attributes)->map([
            'id' => $attributes['id'] ?? null,
            'name' => $attributes['name'] ?? null,
            'email' => $attributes['email'] ?? null,
            'avatar' => $attributes['avatar'] ?? null,
        ]);

        $driver = Mockery::mock();
        $driver->shouldReceive('user')->andReturn($socialUser);
        Socialite::shouldReceive('driver')->with($provider)->andReturn($driver);
    }

    public function test_missing_keys_redirect_back_with_arabic_message(): void
    {
        $this->withSession(['booking_flow' => ['service' => 'online']])
            ->get('/auth/google/redirect?service=online&client_type=individual&step=1')
            ->assertRedirect(route('public.payment', ['service' => 'online', 'client_type' => 'individual', 'step' => 1]))
            ->assertSessionHas('social_error', 'تسجيل الدخول عبر جوجل غير مفعّل حاليًا. يمكنك المتابعة بالبريد الإلكتروني أو كضيف.');

        $this->get('/auth/facebook/redirect?service=phone&client_type=individual&step=1')
            ->assertRedirect(route('public.payment', ['service' => 'phone', 'client_type' => 'individual', 'step' => 1]))
            ->assertSessionHas('social_error', 'تسجيل الدخول عبر فيسبوك غير مفعّل حاليًا. يمكنك المتابعة بالبريد الإلكتروني أو كضيف.');

        $this->assertGuest();
    }

    public function test_redirect_goes_to_provider_and_keeps_booking_service(): void
    {
        $this->configure('google');
        $driver = Mockery::mock();
        $driver->shouldReceive('redirect')->andReturn(redirect('https://accounts.google.com/o/oauth2/auth?client_id=test'));
        Socialite::shouldReceive('driver')->with('google')->andReturn($driver);

        $this->get('/auth/google/redirect?service=office&client_type=individual&step=1')
            ->assertRedirect('https://accounts.google.com/o/oauth2/auth?client_id=test')
            ->assertSessionHas('booking_flow.service', 'office');
    }

    public function test_google_callback_creates_client_and_returns_to_booking_step_two(): void
    {
        $this->configure('google');
        $this->mockSocialUser('google', [
            'id' => 'google-123',
            'name' => 'عميل جوجل',
            'email' => 'Client@Example.com',
            'avatar' => 'https://example.com/avatar.png',
        ]);

        $this->withSession(['booking_flow' => ['service' => 'online', 'current_step' => 1]])
            ->get('/auth/google/callback?code=abc&state=xyz')
            ->assertRedirect(route('public.payment', ['service' => 'online', 'client_type' => 'individual', 'step' => 2]));

        $user = User::where('email', 'client@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('google-123', $user->google_id);
        $this->assertSame('client', $user->role);
        $this->assertTrue($user->is_active);
        $this->assertNotNull($user->email_verified_at);
        $this->assertAuthenticatedAs($user);
        $this->assertSame(2, session('booking_flow.current_step'));
        $this->assertTrue(session('booking_flow.registration_complete'));
    }

    public function test_facebook_callback_links_existing_user_by_email(): void
    {
        $this->configure('facebook');
        $existing = User::forceCreate([
            'name' => 'عميل موجود',
            'username' => 'existing_client',
            'email' => 'existing@example.com',
            'password' => 'password123',
            'role' => 'client',
            'is_active' => true,
        ]);
        $this->mockSocialUser('facebook', [
            'id' => 'fb-456',
            'name' => 'عميل موجود',
            'email' => 'existing@example.com',
        ]);

        $this->withSession(['booking_flow' => ['service' => 'corporate-formation', 'current_step' => 1]])
            ->get('/auth/facebook/callback?code=abc&state=xyz')
            ->assertRedirect(route('public.payment', ['service' => 'corporate-formation', 'client_type' => 'company', 'step' => 2]));

        $this->assertSame(1, User::count());
        $this->assertSame('fb-456', $existing->fresh()->facebook_id);
        $this->assertAuthenticatedAs($existing);
    }

    public function test_callback_logs_in_by_provider_id_without_duplicate(): void
    {
        $this->configure('google');
        $existing = User::forceCreate([
            'name' => 'عميل سابق',
            'username' => 'returning_client',
            'email' => 'returning@example.com',
            'password' => 'password123',
            'role' => 'client',
            'is_active' => true,
            'google_id' => 'google-789',
        ]);
        $this->mockSocialUser('google', [
            'id' => 'google-789',
            'name' => 'عميل سابق',
            'email' => 'returning@example.com',
        ]);

        $this->withSession(['booking_flow' => ['service' => 'phone']])
            ->get('/auth/google/callback?code=abc')
            ->assertRedirect(route('public.payment', ['service' => 'phone', 'client_type' => 'individual', 'step' => 2]));

        $this->assertSame(1, User::count());
        $this->assertAuthenticatedAs($existing);
    }

    public function test_provider_error_and_missing_email_are_graceful(): void
    {
        $this->configure('facebook');

        $this->withSession(['booking_flow' => ['service' => 'online']])
            ->get('/auth/facebook/callback?error=access_denied')
            ->assertRedirect(route('public.payment', ['service' => 'online', 'client_type' => 'individual', 'step' => 1]))
            ->assertSessionHas('social_error');
        $this->assertGuest();

        $this->mockSocialUser('facebook', ['id' => 'fb-no-email', 'name' => 'بدون بريد']);
        $this->withSession(['booking_flow' => ['service' => 'online']])
            ->get('/auth/facebook/callback?code=abc')
            ->assertSessionHas('social_error');
        $this->assertGuest();
        $this->assertSame(0, User::count());
    }

    public function test_booking_buttons_point_to_social_redirect(): void
    {
        $this->get('/payment?service=online&client_type=individual&step=1')
            ->assertOk()
            ->assertSee('data-social="google"', false)
            ->assertSee('data-social="facebook"', false)
            ->assertSee('/auth', false)
            ->assertDontSee('/payment/social', false);
    }
}
