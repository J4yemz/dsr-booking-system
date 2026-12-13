<?php

namespace App\Http\Controllers;

use App\Enums\CottageStatus;
use App\Models\Cottage;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the authenticated guest user's booking dashboard.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $search = $request->string('search')->toString();

        $bookings = $user->bookings()
            ->with('cottage')
            ->when(
                $search !== '',
                fn ($query) => $query->where(function ($q) use ($search) {
                    $q->where('booking_code', 'like', "%{$search}%")
                        ->orWhereHas('cottage', fn ($cottageQuery) => $cottageQuery->where('name', 'like', "%{$search}%"));
                }),
            )
            ->latest()
            ->get();

        $cottages = Cottage::query()
            ->where('status', CottageStatus::Available)
            ->when(
                $search !== '',
                fn ($query) => $query->where('name', 'like', "%{$search}%"),
            )
            ->orderBy('id')
            ->get();

        $calendarMonth = $this->resolveCalendarMonth($request);

        return view('dashboard', [
            'user' => $user,
            'bookings' => $bookings,
            'cottages' => $cottages,
            'search' => $search,
            'availabilityWeeks' => Cottage::availabilityCalendarForMonth($calendarMonth)['weeks'],
            'calendarMonth' => $calendarMonth,
            'calendarRoute' => 'dashboard',
            'isAdminCalendar' => false,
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
