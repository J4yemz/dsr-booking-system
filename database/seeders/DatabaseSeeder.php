<?php

namespace Database\Seeders;

use App\Enums\CottageStatus;
use App\Enums\UserRole;
use App\Models\Cottage;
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

        $cottages = [
            [
                'name' => 'Coral Cove Cottage',
                'slug' => 'coral-cove-cottage',
                'category' => 'beachfront',
                'description' => 'Open-air nipa cottage with unobstructed ocean views, hammock deck, and private charcoal grill nook.',
                'capacity' => 6,
                'day_rate' => 2500.00,
                'overnight_rate' => 4800.00,
                'amenities' => ['Ocean View', 'Power Outlet', 'Hammock Deck', 'Grill Nook'],
                'status' => CottageStatus::Available,
            ],
            [
                'name' => 'Palm Horizon Villa',
                'slug' => 'palm-horizon-villa',
                'category' => 'family',
                'description' => 'Spacious coastal villa with two queen beds, private shower room, dining table, and shaded coconut grove patio.',
                'capacity' => 10,
                'day_rate' => 4200.00,
                'overnight_rate' => 7900.00,
                'amenities' => ['Air-Conditioned', 'Private Bath', 'Dining Table', 'Patio'],
                'status' => CottageStatus::Available,
            ],
            [
                'name' => 'Sunset Driftwood Cabana',
                'slug' => 'sunset-driftwood-cabana',
                'category' => 'cabana',
                'description' => 'Cozy beachfront cabana ideal for couples or small groups seeking calm waves, cushioned loungers, and sunset views.',
                'capacity' => 4,
                'day_rate' => 1800.00,
                'overnight_rate' => 3400.00,
                'amenities' => ['Sunset Facing', 'Wi-Fi', 'Cushioned Loungers'],
                'status' => CottageStatus::Available,
            ],
            [
                'name' => 'Tidewater Bamboo Pavilion',
                'slug' => 'tidewater-bamboo-pavilion',
                'category' => 'pavilion',
                'description' => 'Wide bamboo gathering pavilion with long dining benches, prep sink, ceiling fans, and direct sandy beach access.',
                'capacity' => 16,
                'day_rate' => 5500.00,
                'overnight_rate' => 9500.00,
                'amenities' => ['Group Dining', 'Grill Station', 'Prep Sink', 'Ceiling Fans'],
                'status' => CottageStatus::Available,
            ],
        ];

        foreach ($cottages as $cottage) {
            Cottage::query()->firstOrCreate(
                ['slug' => $cottage['slug']],
                $cottage,
            );
        }
    }
}
