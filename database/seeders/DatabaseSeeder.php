<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Resort Administrator',
                'email' => 'admin@dsrbeachresort.test',
                'role' => UserRole::Admin,
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        User::query()->firstOrCreate(
            ['username' => 'guest'],
            [
                'name' => 'Sample Guest',
                'email' => 'guest@dsrbeachresort.test',
                'role' => UserRole::User,
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

    }
}
