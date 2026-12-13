<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $timestamp = now();

        DB::table('cottages')->insert([
            [
                'name' => 'Aircon Room - 10 Pax',
                'slug' => 'aircon-room-10-pax',
                'category' => 'family',
                'description' => 'Air-conditioned room with bunk and floor sleeping space for groups of up to 10 guests.',
                'capacity' => 10,
                'day_rate' => 4200,
                'overnight_rate' => 7900,
                'amenities' => json_encode(['Air-Conditioned', 'Bunk Beds', 'Indoor Seating']),
                'photos' => json_encode([
                    'cottages/Aircon-Room-10pax1.jpg',
                    'cottages/Aircon-Room-10pax2.jpg',
                    'cottages/Aircon-Room-10pax3.jpg',
                ]),
                'status' => 'available',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'Aircon Room - 2 Pax',
                'slug' => 'aircon-room-2-pax',
                'category' => 'cabana',
                'description' => 'A compact air-conditioned room with a double bed for up to two guests.',
                'capacity' => 2,
                'day_rate' => 1800,
                'overnight_rate' => 3400,
                'amenities' => json_encode(['Air-Conditioned', 'Double Bed']),
                'photos' => json_encode([
                    'cottages/Aircon-Room-2pax1.jpg',
                    'cottages/Aircon-Room-2pax2.jpg',
                ]),
                'status' => 'available',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'Surf Hut - 10 Pax',
                'slug' => 'surf-hut-10-pax',
                'category' => 'beachfront',
                'description' => 'A beachfront surf hut with shared bunk sleeping space for groups of up to 10 guests.',
                'capacity' => 10,
                'day_rate' => 4200,
                'overnight_rate' => 7900,
                'amenities' => json_encode(['Beachfront', 'Bunk Beds', 'Shared Seating']),
                'photos' => json_encode([
                    'cottages/Surf-Hut-10pax1.jpg',
                    'cottages/Surf-Hut-10pax2.jpg',
                    'cottages/Surf-Hut-10pax3.jpg',
                    'cottages/Surf-Hut-10pax4.jpg',
                ]),
                'status' => 'available',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'Surf Hut - 5 Pax',
                'slug' => 'surf-hut-5-pax',
                'category' => 'beachfront',
                'description' => 'A rustic beachfront surf hut with shared bunk sleeping space for up to five guests.',
                'capacity' => 5,
                'day_rate' => 2500,
                'overnight_rate' => 4800,
                'amenities' => json_encode(['Beachfront', 'Bunk Beds', 'Shared Seating']),
                'photos' => json_encode([
                    'cottages/Surf-Hut-5pax1.jpg',
                    'cottages/Surf-Hut-5pax2.jpg',
                    'cottages/Surf-Hut-5pax3.jpg',
                ]),
                'status' => 'available',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ]);
    }

    public function down(): void {}
};
