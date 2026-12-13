<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\BookingType;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\Cottage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthAndBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_must_create_account_or_login_before_booking(): void
    {
        $cottage = Cottage::factory()->create();

        $this->get('/bookings/create')->assertRedirect('/login');
        $this->post('/bookings', [
            'cottage_id' => $cottage->id,
            'booking_type' => BookingType::DayUse->value,
            'check_in_date' => now()->addDay()->toDateString(),
            'guests_count' => 2,
        ])->assertRedirect('/login');
    }

    public function test_login_and_registration_pages_include_mobile_navigation(): void
    {
        foreach (['/login', '/register'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('data-app-menu-toggle', false)
                ->assertSee('id="app-mobile-menu"', false)
                ->assertSee('Create Account');
        }
    }

    public function test_login_page_has_google_sign_in_button_with_registered_routes(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('href="'.url('/auth/google').'"', false)
            ->assertSee('Continue with Google');

        $this->assertTrue(Route::has('auth.google.redirect'));
        $this->assertTrue(Route::has('auth.google.callback'));
    }

    public function test_admin_lists_render_mobile_friendly_booking_cottage_and_block_cards(): void
    {
        $admin = User::factory()->admin()->create();
        $guest = User::factory()->create(['name' => 'Avery Guest', 'username' => 'avery_guest']);
        $cottage = Cottage::factory()->create(['name' => 'Seaside Cottage']);
        $date = now()->addDays(4)->toDateString();

        Booking::query()->create([
            'booking_code' => 'DSR-2026-MOBILE',
            'user_id' => $guest->id,
            'cottage_id' => $cottage->id,
            'booking_type' => BookingType::DayUse,
            'check_in_date' => $date,
            'check_out_date' => $date,
            'guests_count' => 2,
            'total_amount' => 2500,
            'payment_status' => PaymentStatus::Unpaid,
            'status' => BookingStatus::Pending,
        ]);

        BlockedDate::query()->create([
            'cottage_id' => $cottage->id,
            'blocked_date' => now()->addDays(5)->toDateString(),
            'reason' => 'Mobile view test block',
        ]);

        $this->actingAs($admin)->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('lg:hidden', false)
            ->assertSee('DSR-2026-MOBILE');

        $this->actingAs($admin)->get('/admin/bookings')
            ->assertOk()
            ->assertSee('lg:hidden', false)
            ->assertSee('Save Status');

        $this->actingAs($admin)->get('/admin/cottages')
            ->assertOk()
            ->assertSee('lg:hidden', false)
            ->assertSee('Seaside Cottage');

        $this->actingAs($admin)->get('/admin/blocked-dates')
            ->assertOk()
            ->assertSee('lg:hidden', false)
            ->assertSee('Mobile view test block');
    }

    public function test_user_can_register_with_email_username_and_confirm_password(): void
    {
        $this->post('/register', [
            'name' => 'Maria Santos',
            'username' => 'mariasantos',
            'email' => 'maria@example.com',
            'password' => 'secret1234',
            'password_confirmation' => 'wrongpass',
        ])->assertSessionHasErrors('password');

        $response = $this->post('/register', [
            'name' => 'Maria Santos',
            'username' => 'MariaSantos',
            'email' => 'MARIA@example.com',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'username' => 'mariasantos',
            'email' => 'maria@example.com',
            'role' => UserRole::User->value,
        ]);
    }

    public function test_registration_rejects_an_email_already_in_use(): void
    {
        User::factory()->create(['email' => 'maria@example.com']);

        $this->post('/register', [
            'name' => 'Another Maria',
            'username' => 'anothermaria',
            'email' => 'MARIA@example.com',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_user_and_admin_login_with_email_only_and_redirect_by_role(): void
    {
        $guest = User::factory()->create([
            'username' => 'beachguest',
            'email' => 'guest@example.com',
            'role' => UserRole::User,
        ]);

        $admin = User::factory()->admin()->create([
            'username' => 'resortadmin',
            'email' => 'admin@example.com',
        ]);

        $this->get('/login')
            ->assertOk()
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertDontSee('name="username"', false);

        $this->post('/login', [
            'email' => 'GUEST@example.com',
            'password' => 'password',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($guest);

        $this->post('/logout')->assertRedirect('/');

        $this->post('/login', [
            'email' => 'ADMIN@example.com',
            'password' => 'password',
        ])->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_google_login_uses_the_google_name_and_reuses_an_existing_email_account(): void
    {
        $user = User::factory()->create([
            'name' => 'Existing Guest',
            'email' => 'guest@example.com',
            'google_id' => null,
        ]);
        $googleUser = $this->mockGoogleUser('google-guest', 'GUEST@example.com', 'Google Guest');
        $provider = \Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andReturn($googleUser);
        Socialite::shouldReceive('driver')->once()->with('google')->andReturn($provider);

        $this->get('/auth/google/callback')
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'google_id' => 'google-guest',
        ]);
        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Welcome, Existing Guest')
            ->assertSee('Signed in as Existing Guest');
    }

    public function test_google_login_creates_an_account_with_the_google_email_and_name(): void
    {
        $googleUser = $this->mockGoogleUser('google-new', 'newguest@example.com', 'New Google Guest');
        $provider = \Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andReturn($googleUser);
        Socialite::shouldReceive('driver')->once()->with('google')->andReturn($provider);

        $this->get('/auth/google/callback')
            ->assertRedirect('/dashboard');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'New Google Guest',
            'email' => 'newguest@example.com',
            'google_id' => 'google-new',
            'password' => null,
        ]);
        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Welcome, New Google Guest')
            ->assertSee('Signed in as New Google Guest');
    }

    public function test_non_admin_user_cannot_access_admin_routes(): void
    {
        $user = User::factory()->create(['role' => UserRole::User]);

        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($user)->get('/admin/cottages')->assertForbidden();
        $this->actingAs($user)->get('/admin/bookings')->assertForbidden();
    }

    public function test_authenticated_user_can_book_cottage_and_double_booking_is_blocked(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $cottage = Cottage::factory()->create([
            'capacity' => 6,
            'day_rate' => 2500.00,
            'overnight_rate' => 4800.00,
        ]);

        $date = now()->addDays(3)->toDateString();

        $this->actingAs($user)->post('/bookings', [
            'cottage_id' => $cottage->id,
            'booking_type' => BookingType::DayUse->value,
            'check_in_date' => $date,
            'guests_count' => 4,
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('bookings', [
            'user_id' => $user->id,
            'cottage_id' => $cottage->id,
            'total_amount' => 2500.00,
            'status' => BookingStatus::Pending->value,
        ]);

        $this->actingAs($otherUser)->post('/bookings', [
            'cottage_id' => $cottage->id,
            'booking_type' => BookingType::DayUse->value,
            'check_in_date' => $date,
            'guests_count' => 2,
        ])->assertSessionHasErrors('check_in_date');

        $booking = Booking::query()->firstOrFail();
        $this->actingAs($otherUser)
            ->patch("/bookings/{$booking->id}/cancel")
            ->assertForbidden();

        $this->actingAs($user)
            ->patch("/bookings/{$booking->id}/cancel")
            ->assertRedirect();

        $this->assertSame(BookingStatus::Cancelled, $booking->fresh()->status);
    }

    public function test_admin_can_manage_cottages_and_update_booking_status(): void
    {
        $admin = User::factory()->admin()->create();
        $guest = User::factory()->create();

        $this->actingAs($admin)->post('/admin/cottages', [
            'name' => 'Lagoon View Hut',
            'category' => 'beachfront',
            'description' => 'Quiet beachfront cottage near the lagoon.',
            'capacity' => 8,
            'day_rate' => 3000,
            'overnight_rate' => 5500,
            'amenities' => 'Ocean View, Grill Area',
            'status' => 'available',
        ])->assertRedirect('/admin/cottages');

        $cottage = Cottage::query()->where('slug', 'lagoon-view-hut')->firstOrFail();

        $this->actingAs($guest)->post('/bookings', [
            'cottage_id' => $cottage->id,
            'booking_type' => BookingType::Overnight->value,
            'check_in_date' => now()->addDays(2)->toDateString(),
            'check_out_date' => now()->addDays(4)->toDateString(),
            'guests_count' => 5,
        ])->assertRedirect('/dashboard');

        $booking = Booking::query()->firstOrFail();
        $this->assertSame('11000.00', (string) $booking->total_amount);

        $this->actingAs($admin)->patch("/admin/bookings/{$booking->id}/status", [
            'status' => BookingStatus::Confirmed->value,
            'payment_status' => PaymentStatus::Paid->value,
        ])->assertRedirect();

        $booking->refresh();
        $this->assertSame(BookingStatus::Confirmed, $booking->status);
        $this->assertSame(PaymentStatus::Paid, $booking->payment_status);
    }

    public function test_admin_can_manage_blocked_dates_and_bookings_are_rejected_on_blocked_dates(): void
    {
        $admin = User::factory()->admin()->create();
        $guest = User::factory()->create();
        $cottage = Cottage::factory()->create(['capacity' => 6]);
        $blockedDate = now()->addDays(5)->toDateString();

        $this->actingAs($guest)->get('/admin/blocked-dates')->assertForbidden();

        $this->actingAs($admin)->post('/admin/blocked-dates', [
            'cottage_id' => $cottage->id,
            'blocked_date' => $blockedDate,
            'reason' => 'Roof maintenance',
        ])->assertRedirect('/admin/blocked-dates');

        $block = BlockedDate::query()->firstOrFail();

        $this->actingAs($guest)->post('/bookings', [
            'cottage_id' => $cottage->id,
            'booking_type' => BookingType::DayUse->value,
            'check_in_date' => $blockedDate,
            'guests_count' => 2,
        ])->assertSessionHasErrors('check_in_date');

        $this->actingAs($guest)->post('/bookings', [
            'cottage_id' => $cottage->id,
            'booking_type' => BookingType::Overnight->value,
            'check_in_date' => now()->addDays(4)->toDateString(),
            'check_out_date' => now()->addDays(6)->toDateString(),
            'guests_count' => 2,
        ])->assertSessionHasErrors('check_in_date');

        $this->actingAs($admin)->patch("/admin/blocked-dates/{$block->id}", [
            'cottage_id' => null,
            'blocked_date' => $blockedDate,
            'reason' => 'Resort-wide event',
        ])->assertRedirect('/admin/blocked-dates');

        $this->assertNull($block->fresh()->cottage_id);
        $this->assertSame('Resort-wide event', $block->fresh()->reason);

        $this->actingAs($admin)->delete("/admin/blocked-dates/{$block->id}")
            ->assertRedirect('/admin/blocked-dates');

        $this->assertDatabaseCount('blocked_dates', 0);

        $this->actingAs($guest)->post('/bookings', [
            'cottage_id' => $cottage->id,
            'booking_type' => BookingType::DayUse->value,
            'check_in_date' => $blockedDate,
            'guests_count' => 2,
        ])->assertRedirect('/dashboard');
    }

    public function test_users_and_admins_can_see_cottage_availability_and_block_reasons(): void
    {
        $admin = User::factory()->admin()->create();
        $guest = User::factory()->create();
        $cottage = Cottage::factory()->create();
        $calendarMonth = now()->addMonth()->startOfMonth();
        $blockedDate = $calendarMonth->copy()->addDays(3)->toDateString();
        $reservedDate = $calendarMonth->copy()->addDays(4)->toDateString();

        BlockedDate::query()->create([
            'cottage_id' => $cottage->id,
            'blocked_date' => $blockedDate,
            'reason' => 'Roof maintenance',
        ]);

        Booking::query()->create([
            'booking_code' => 'DSR-2026-TEST01',
            'cottage_id' => $cottage->id,
            'user_id' => $guest->id,
            'booking_type' => BookingType::DayUse,
            'check_in_date' => $reservedDate,
            'check_out_date' => $reservedDate,
            'guests_count' => 2,
            'total_amount' => 2500,
            'payment_status' => PaymentStatus::Unpaid,
            'status' => BookingStatus::Confirmed,
        ]);

        $this->actingAs($guest)->get('/dashboard?month='.$calendarMonth->format('Y-m'))
            ->assertOk()
            ->assertSee('lg:hidden', false)
            ->assertSee('lg:block', false)
            ->assertSee('Cancel Booking')
            ->assertSee('Cottage Availability')
            ->assertSee('Roof maintenance')
            ->assertSee('Booked');

        $this->actingAs($guest)->get('/bookings/create')
            ->assertOk()
            ->assertSee('Roof maintenance');

        $this->actingAs($guest)->post('/bookings', [
            'cottage_id' => $cottage->id,
            'booking_type' => BookingType::DayUse->value,
            'check_in_date' => $blockedDate,
            'guests_count' => 2,
        ])->assertSessionHasErrors(['check_in_date' => 'One or more selected dates are blocked: Roof maintenance']);

        $this->actingAs($admin)->get('/admin/dashboard?month='.$calendarMonth->format('Y-m'))
            ->assertOk()
            ->assertSee('Cottage Availability')
            ->assertSee('Roof maintenance')
            ->assertSee('Booked');
    }

    public function test_admin_can_upload_cottage_photos_and_public_catalog_displays_them(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/cottages', [
            'name' => 'Palm Beach Hut',
            'category' => 'beachfront',
            'description' => 'A shaded hut beside the beach.',
            'capacity' => 5,
            'day_rate' => 2500,
            'overnight_rate' => 4800,
            'amenities' => 'Beach access, Seating',
            'status' => 'available',
            'photos' => [UploadedFile::fake()->create('palm-hut.jpg', 10, 'image/jpeg')],
        ])->assertRedirect('/admin/cottages');

        $cottage = Cottage::query()->where('slug', 'palm-beach-hut')->firstOrFail();
        $photoPath = str_replace('storage/', '', $cottage->photos[0]);

        Storage::disk('public')->assertExists($photoPath);

        $this->get('/')
            ->assertOk()
            ->assertSee('data-cottage-slideshow', false)
            ->assertSee('Aircon Room - 10 Pax')
            ->assertSee($cottage->photos[0], false);
    }

    private function mockGoogleUser(string $id, string $email, string $name): SocialiteUser
    {
        $googleUser = \Mockery::mock(SocialiteUser::class);
        $googleUser->shouldReceive('getId')->twice()->andReturn($id);
        $googleUser->shouldReceive('getEmail')->once()->andReturn($email);
        $googleUser->shouldReceive('getName')->zeroOrMoreTimes()->andReturn($name);

        return $googleUser;
    }
}
