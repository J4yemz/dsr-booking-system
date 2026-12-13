<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_the_profile_page(): void
    {
        $this->get('/profile')->assertRedirect('/login');
    }

    public function test_password_user_must_provide_the_current_password_to_change_it(): void
    {
        $user = User::factory()->create(['google_id' => null]);

        $this->actingAs($user)->get('/profile')
            ->assertOk()
            ->assertSee('name="current_password"', false);

        $this->put('/profile/password', [
            'password' => 'new-secret-123',
            'password_confirmation' => 'new-secret-123',
        ])->assertSessionHasErrors('current_password');

        $this->put('/profile/password', [
            'current_password' => 'wrong-password',
            'password' => 'new-secret-123',
            'password_confirmation' => 'new-secret-123',
        ])->assertSessionHasErrors('current_password');

        $this->put('/profile/password', [
            'current_password' => 'password',
            'password' => 'new-secret-123',
            'password_confirmation' => 'new-secret-123',
        ])->assertRedirect('/profile');

        $this->assertTrue(Hash::check('new-secret-123', $user->fresh()->password));
    }

    public function test_google_user_can_set_a_password_without_a_current_password(): void
    {
        $user = User::factory()->create(['google_id' => 'google-profile-user']);

        $this->actingAs($user)->get('/profile')
            ->assertOk()
            ->assertSee('You can set or update a password here')
            ->assertDontSee('name="current_password"', false);

        $this->put('/profile/password', [
            'password' => 'new-google-secret',
            'password_confirmation' => 'new-google-secret',
        ])->assertRedirect('/profile');

        $this->assertTrue(Hash::check('new-google-secret', $user->fresh()->password));
    }
}
