<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Enums\BookingType;
use App\Enums\CottageStatus;
use Carbon\CarbonImmutable;
use Database\Factories\CottageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

#[Fillable([
    'name',
    'slug',
    'category',
    'description',
    'capacity',
    'day_rate',
    'overnight_rate',
    'amenities',
    'photos',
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
            'photos' => 'array',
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

    /**
     * Build day-use availability details for each cottage in a calendar month.
     *
     * @return array{weeks: array<int, array<int, array{date: CarbonImmutable, cottages: array<int, array{id: int, name: string, slug: string, status: string, reason: ?string, is_past: bool}>, available_count: int}|null>>}
     */
    public static function availabilityCalendarForMonth(CarbonImmutable $month, bool $includeUnavailable = false): array
    {
        $monthStart = $month->startOfMonth();
        $monthEnd = $month->endOfMonth();
        $cottages = static::query()
            ->when(! $includeUnavailable, fn (Builder $query): Builder => $query->where('status', CottageStatus::Available))
            ->orderBy('name')
            ->get();
        $cottageIds = $cottages->modelKeys();

        $bookings = Booking::query()
            ->whereIn('cottage_id', $cottageIds)
            ->where('status', '!=', BookingStatus::Cancelled)
            ->whereDate('check_in_date', '<=', $monthEnd->toDateString())
            ->whereDate('check_out_date', '>=', $monthStart->toDateString())
            ->get(['cottage_id', 'booking_type', 'check_in_date', 'check_out_date']);

        $blockedDates = BlockedDate::query()
            ->whereBetween('blocked_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->where(function (Builder $query) use ($cottageIds): void {
                $query->whereNull('cottage_id')->orWhereIn('cottage_id', $cottageIds);
            })
            ->get(['cottage_id', 'blocked_date', 'reason']);

        $calendarStart = $monthStart->startOfWeek(Carbon::SUNDAY);
        $calendarEnd = $monthEnd->endOfWeek(Carbon::SATURDAY);
        $calendarDays = [];

        for ($date = $calendarStart; $date->lessThanOrEqualTo($calendarEnd); $date = $date->addDay()) {
            if ($date->month !== $monthStart->month) {
                $calendarDays[] = null;

                continue;
            }

            $dateString = $date->toDateString();
            $dayCottages = [];
            $availableCount = 0;

            foreach ($cottages as $cottage) {
                $cottageBlocks = $blockedDates->filter(fn (BlockedDate $block): bool => $block->blocked_date->toDateString() === $dateString
                    && ($block->cottage_id === null || $block->cottage_id === $cottage->id)
                );
                $isBooked = $bookings->contains(function (Booking $booking) use ($cottage, $dateString): bool {
                    if ($booking->cottage_id !== $cottage->id) {
                        return false;
                    }

                    $checkIn = $booking->check_in_date->toDateString();

                    return $booking->booking_type === BookingType::DayUse
                        ? $checkIn === $dateString
                        : $checkIn <= $dateString && $booking->check_out_date->toDateString() > $dateString;
                });

                $status = match (true) {
                    $cottage->status !== CottageStatus::Available => 'unavailable',
                    $cottageBlocks->isNotEmpty() => 'blocked',
                    $isBooked => 'booked',
                    default => 'available',
                };
                $reason = $cottageBlocks
                    ->pluck('reason')
                    ->filter()
                    ->unique()
                    ->implode('; ');

                if ($status === 'available' && ! $date->isBefore(CarbonImmutable::today())) {
                    $availableCount++;
                }

                $dayCottages[] = [
                    'id' => $cottage->id,
                    'name' => $cottage->name,
                    'slug' => $cottage->slug,
                    'status' => $status,
                    'reason' => $reason !== '' ? $reason : null,
                    'is_past' => $date->isBefore(CarbonImmutable::today()),
                ];
            }

            $calendarDays[] = [
                'date' => $date,
                'cottages' => $dayCottages,
                'available_count' => $availableCount,
            ];
        }

        return ['weeks' => array_chunk($calendarDays, 7)];
    }
}
