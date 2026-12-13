<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_seeder_creates_sample_accounts_idempotently(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseHas('users', [
            'username' => 'admin',
            'role' => UserRole::Admin->value,
        ]);
        $this->assertDatabaseHas('users', [
            'username' => 'guest',
            'role' => UserRole::User->value,
        ]);
    }
}
