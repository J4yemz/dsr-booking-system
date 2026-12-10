<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Cottage;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the resort admin dashboard with operational metrics.
     */
    public function index(): View
    {
        $stats = [
            'cottages_count' => Cottage::query()->count(),
            'pending_bookings' => Booking::query()->where('status', BookingStatus::Pending)->count(),
            'confirmed_bookings' => Booking::query()->where('status', BookingStatus::Confirmed)->count(),
            'registered_guests' => User::query()->where('role', UserRole::User)->count(),
            'paid_revenue' => (float) Booking::query()
                ->where('payment_status', PaymentStatus::Paid)
                ->where('status', '!=', BookingStatus::Cancelled)
                ->sum('total_amount'),
        ];

        $recentBookings = Booking::query()
            ->with(['user', 'cottage'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentBookings' => $recentBookings,
        ]);
    }
}
