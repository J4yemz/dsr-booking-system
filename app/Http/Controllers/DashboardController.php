<?php

namespace App\Http\Controllers;

use App\Enums\CottageStatus;
use App\Models\Cottage;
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

        return view('dashboard', [
            'user' => $user,
            'bookings' => $bookings,
            'cottages' => $cottages,
            'search' => $search,
        ]);
    }
}
