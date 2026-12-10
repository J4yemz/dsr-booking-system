<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Enums\BookingType;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'booking_code',
    'user_id',
    'cottage_id',
    'booking_type',
    'check_in_date',
    'check_out_date',
    'guests_count',
    'total_amount',
    'payment_status',
    'payment_reference',
    'status',
    'special_requests',
    'cancelled_at',
    'cancellation_reason',
])]
class Booking extends Model
{
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'booking_type' => BookingType::class,
            'check_in_date' => 'date',
            'check_out_date' => 'date',
            'guests_count' => 'integer',
            'total_amount' => 'decimal:2',
            'payment_status' => PaymentStatus::class,
            'status' => BookingStatus::class,
            'cancelled_at' => 'datetime',
        ];
    }

    /**
     * Get the guest user who owns the booking.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the reserved cottage.
     */
    public function cottage(): BelongsTo
    {
        return $this->belongsTo(Cottage::class);
    }
}
