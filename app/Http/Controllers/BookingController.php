<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Enums\BookingType;
use App\Enums\CottageStatus;
use App\Enums\PaymentStatus;
use App\Http\Requests\StoreBookingRequest;
use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\Cottage;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Show the cottage booking creation form (authenticated users only).
     */
    public function create(Request $request): View
    {
        $cottages = Cottage::query()
            ->where('status', CottageStatus::Available)
            ->orderBy('id')
            ->get();

        $selectedCottage = null;
        if ($request->filled('cottage')) {
            $selectedCottage = $cottages->firstWhere('slug', $request->string('cottage')->toString());
        } elseif ($request->filled('cottage_id')) {
            $selectedCottage = $cottages->firstWhere('id', $request->integer('cottage_id'));
        }

        $blockedDates = BlockedDate::query()
            ->with('cottage')
            ->whereDate('blocked_date', '>=', now()->toDateString())
            ->whereDate('blocked_date', '<=', now()->addMonths(3)->toDateString())
            ->orderBy('blocked_date')
            ->get();

        return view('bookings.create', [
            'cottages' => $cottages,
            'selectedCottage' => $selectedCottage ?? $cottages->first(),
            'defaultType' => $request->string('stay_type', BookingType::DayUse->value)->toString(),
            'defaultDate' => $request->string('check_in_date', now()->toDateString())->toString(),
            'blockedDates' => $blockedDates,
        ]);
    }

    /**
     * Store a newly created cottage reservation with concurrency-safe overlap protection.
     */
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $bookingType = BookingType::from($request->string('booking_type')->toString());
        $checkIn = CarbonImmutable::parse($request->string('check_in_date')->toString())->startOfDay();

        if ($bookingType === BookingType::Overnight) {
            if (! $request->filled('check_out_date')) {
                throw ValidationException::withMessages([
                    'check_out_date' => 'Check-out date is required for overnight stays.',
                ]);
            }

            $checkOut = CarbonImmutable::parse($request->string('check_out_date')->toString())->startOfDay();
            if ($checkOut->lessThanOrEqualTo($checkIn)) {
                throw ValidationException::withMessages([
                    'check_out_date' => 'Check-out date must be after the check-in date.',
                ]);
            }
        } else {
            $checkOut = $checkIn;
        }

        $guestsCount = $request->integer('guests_count');

        $booking = DB::transaction(function () use ($request, $bookingType, $checkIn, $checkOut, $guestsCount): Booking {
            $cottage = Cottage::query()
                ->whereKey($request->integer('cottage_id'))
                ->lockForUpdate()
                ->firstOrFail();

            if ($cottage->status !== CottageStatus::Available) {
                throw ValidationException::withMessages([
                    'cottage_id' => 'This cottage is currently unavailable for booking.',
                ]);
            }

            if ($guestsCount > $cottage->capacity) {
                throw ValidationException::withMessages([
                    'guests_count' => "Guest count exceeds {$cottage->name} capacity ({$cottage->capacity} max).",
                ]);
            }

            $checkInDate = $checkIn->toDateString();
            $checkOutDate = $checkOut->toDateString();

            $blockedDates = BlockedDate::query()
                ->where(function (Builder $query) use ($cottage): void {
                    $query->whereNull('cottage_id')
                        ->orWhere('cottage_id', $cottage->id);
                })
                ->when(
                    $bookingType === BookingType::DayUse,
                    fn (Builder $query): Builder => $query->whereDate('blocked_date', $checkInDate),
                    fn (Builder $query): Builder => $query->whereDate('blocked_date', '>=', $checkInDate)
                        ->whereDate('blocked_date', '<', $checkOutDate),
                )
                ->get(['blocked_date', 'reason']);

            if ($blockedDates->isNotEmpty()) {
                $blockReasons = $blockedDates->pluck('reason')->filter()->unique()->implode('; ');
                $message = $blockReasons !== ''
                    ? "One or more selected dates are blocked: {$blockReasons}"
                    : 'One or more selected dates are blocked for resort maintenance or a private event.';

                throw ValidationException::withMessages([
                    'check_in_date' => $message,
                ]);
            }

            $hasConflict = Booking::query()
                ->where('cottage_id', $cottage->id)
                ->where('status', '!=', BookingStatus::Cancelled->value)
                ->where(function (Builder $query) use ($bookingType, $checkInDate, $checkOutDate): void {
                    if ($bookingType === BookingType::DayUse) {
                        $query->where(function (Builder $sub) use ($checkInDate): void {
                            $sub->where('booking_type', BookingType::DayUse->value)
                                ->whereDate('check_in_date', $checkInDate);
                        })->orWhere(function (Builder $sub) use ($checkInDate): void {
                            $sub->where('booking_type', BookingType::Overnight->value)
                                ->whereDate('check_in_date', '<=', $checkInDate)
                                ->whereDate('check_out_date', '>', $checkInDate);
                        });
                    } else {
                        $query->where(function (Builder $sub) use ($checkInDate, $checkOutDate): void {
                            $sub->where('booking_type', BookingType::DayUse->value)
                                ->whereDate('check_in_date', '>=', $checkInDate)
                                ->whereDate('check_in_date', '<', $checkOutDate);
                        })->orWhere(function (Builder $sub) use ($checkInDate, $checkOutDate): void {
                            $sub->where('booking_type', BookingType::Overnight->value)
                                ->whereDate('check_in_date', '<', $checkOutDate)
                                ->whereDate('check_out_date', '>', $checkInDate);
                        });
                    }
                })
                ->exists();

            if ($hasConflict) {
                throw ValidationException::withMessages([
                    'check_in_date' => 'This cottage is already reserved for the selected dates.',
                ]);
            }

            $totalAmount = $bookingType === BookingType::DayUse
                ? (float) $cottage->day_rate
                : $checkIn->diffInDays($checkOut) * (float) $cottage->overnight_rate;

            return Booking::query()->create([
                'booking_code' => 'DSR-'.now()->format('Y').'-'.strtoupper(Str::random(6)),
                'user_id' => $request->user()->id,
                'cottage_id' => $cottage->id,
                'booking_type' => $bookingType,
                'check_in_date' => $checkInDate,
                'check_out_date' => $checkOutDate,
                'guests_count' => $guestsCount,
                'total_amount' => $totalAmount,
                'payment_status' => PaymentStatus::Unpaid,
                'status' => BookingStatus::Pending,
                'special_requests' => $request->filled('special_requests')
                    ? $request->string('special_requests')->trim()->toString()
                    : null,
            ]);
        });

        return redirect()->route('dashboard')
            ->with('status', "Reservation {$booking->booking_code} submitted and awaiting admin confirmation.");
    }

    /**
     * Cancel an existing booking owned by the authenticated user.
     */
    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        Gate::authorize('cancel', $booking);

        if ($booking->status === BookingStatus::Cancelled) {
            return back()->with('status', 'This booking is already cancelled.');
        }

        if ($booking->status === BookingStatus::Completed || $booking->status === BookingStatus::CheckedIn) {
            return back()->withErrors(['booking' => 'Checked-in or completed bookings cannot be cancelled online.']);
        }

        $booking->update([
            'status' => BookingStatus::Cancelled,
            'cancelled_at' => now(),
            'cancellation_reason' => 'Cancelled by user',
        ]);

        return back()->with('status', "Booking {$booking->booking_code} has been cancelled.");
    }
}
