<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * List all resort bookings for admin review.
     */
    public function index(Request $request): View
    {
        $statusFilter = $request->string('status')->toString();
        $search = $request->string('search')->toString();

        $bookings = Booking::query()
            ->with(['user', 'cottage'])
            ->when(
                $statusFilter !== '',
                fn ($query) => $query->where('status', $statusFilter),
            )
            ->when(
                $search !== '',
                fn ($query) => $query->where(function ($q) use ($search) {
                    $q->where('booking_code', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%"))
                        ->orWhereHas('cottage', fn ($cottageQuery) => $cottageQuery->where('name', 'like', "%{$search}%"));
                }),
            )
            ->latest()
            ->get();

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'statusFilter' => $statusFilter,
            'search' => $search,
        ]);
    }

    /**
     * Update booking status and payment status.
     */
    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(BookingStatus::class)],
            'payment_status' => ['required', Rule::enum(PaymentStatus::class)],
        ]);

        $newStatus = BookingStatus::from($validated['status']);

        $booking->update([
            'status' => $newStatus,
            'payment_status' => PaymentStatus::from($validated['payment_status']),
            'cancelled_at' => $newStatus === BookingStatus::Cancelled ? ($booking->cancelled_at ?? now()) : null,
            'cancellation_reason' => $newStatus === BookingStatus::Cancelled ? 'Updated by admin' : null,
        ]);

        return back()->with('status', "Updated booking {$booking->booking_code}.");
    }
}
