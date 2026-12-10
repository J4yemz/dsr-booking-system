<?php

namespace App\Models;

use App\Enums\CottageStatus;
use Database\Factories\CottageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'slug',
    'category',
    'description',
    'capacity',
    'day_rate',
    'overnight_rate',
    'amenities',
    'status',
])]
class Cottage extends Model
{
    /** @use HasFactory<CottageFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'day_rate' => 'decimal:2',
            'overnight_rate' => 'decimal:2',
            'amenities' => 'array',
            'status' => CottageStatus::class,
        ];
    }

    /**
     * Get bookings associated with this cottage.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get blocked dates associated with this cottage.
     */
    public function blockedDates(): HasMany
    {
        return $this->hasMany(BlockedDate::class);
    }
}
