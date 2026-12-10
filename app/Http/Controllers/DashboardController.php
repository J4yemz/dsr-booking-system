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

        $bookings = $user->bookings()
            ->with('cottage')
            ->latest()
            ->get();

        $cottages = Cottage::query()
            ->where('status', CottageStatus::Available)
            ->orderBy('id')
            ->get();

        return view('dashboard', [
            'user' => $user,
            'bookings' => $bookings,
            'cottages' => $cottages,
        ]);
    }
}
