<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Cottage;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the resort admin dashboard with operational metrics.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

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
            ->limit(10)
            ->get();

        $calendarMonth = $this->resolveCalendarMonth($request);

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentBookings' => $recentBookings,
            'search' => $search,
            'availabilityWeeks' => Cottage::availabilityCalendarForMonth($calendarMonth, includeUnavailable: true)['weeks'],
            'calendarMonth' => $calendarMonth,
            'calendarRoute' => 'admin.dashboard',
            'isAdminCalendar' => true,
        ]);
    }

    private function resolveCalendarMonth(Request $request): CarbonImmutable
    {
        $month = $request->query('month');

        if (! is_string($month) || preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month) !== 1) {
            return CarbonImmutable::now()->startOfMonth();
        }

        return CarbonImmutable::parse($month.'-01')->startOfMonth();
    }
}
