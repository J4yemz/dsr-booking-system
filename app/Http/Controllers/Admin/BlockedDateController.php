<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBlockedDateRequest;
use App\Models\BlockedDate;
use App\Models\Cottage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BlockedDateController extends Controller
{
    /**
     * Display all blocked dates and the form to add a new block.
     */
    public function index(): View
    {
        $blockedDates = BlockedDate::query()
            ->with('cottage')
            ->orderBy('blocked_date')
            ->get();

        $cottages = Cottage::query()
            ->orderBy('name')
            ->get();

        return view('admin.blocked-dates.index', [
            'blockedDates' => $blockedDates,
            'cottages' => $cottages,
        ]);
    }

    /**
     * Store a newly blocked cottage or resort-wide date.
     */
    public function store(StoreBlockedDateRequest $request): RedirectResponse
    {
        $cottageId = $request->filled('cottage_id') ? $request->integer('cottage_id') : null;
        $blockedDate = $request->string('blocked_date')->toString();

        $alreadyExists = BlockedDate::query()
            ->whereDate('blocked_date', $blockedDate)
            ->when(
                $cottageId === null,
                fn ($query) => $query->whereNull('cottage_id'),
                fn ($query) => $query->where('cottage_id', $cottageId),
            )
            ->exists();

        if ($alreadyExists) {
            return back()
                ->withInput()
                ->withErrors(['blocked_date' => 'That date is already blocked for the selected scope.']);
        }

        BlockedDate::query()->create([
            'cottage_id' => $cottageId,
            'blocked_date' => $blockedDate,
            'reason' => $request->filled('reason')
                ? $request->string('reason')->trim()->toString()
                : null,
        ]);

        return redirect()->route('admin.blocked-dates.index')
            ->with('status', "Blocked date {$blockedDate} added.");
    }

    /**
     * Update an existing blocked date record.
     */
    public function update(StoreBlockedDateRequest $request, BlockedDate $blockedDate): RedirectResponse
    {
        $cottageId = $request->filled('cottage_id') ? $request->integer('cottage_id') : null;
        $newDate = $request->string('blocked_date')->toString();

        $duplicateExists = BlockedDate::query()
            ->where('id', '!=', $blockedDate->id)
            ->whereDate('blocked_date', $newDate)
            ->when(
                $cottageId === null,
                fn ($query) => $query->whereNull('cottage_id'),
                fn ($query) => $query->where('cottage_id', $cottageId),
            )
            ->exists();

        if ($duplicateExists) {
            return back()->withErrors(['blocked_date' => 'Another block already exists for that date and scope.']);
        }

        $blockedDate->update([
            'cottage_id' => $cottageId,
            'blocked_date' => $newDate,
            'reason' => $request->filled('reason')
                ? $request->string('reason')->trim()->toString()
                : null,
        ]);

        return redirect()->route('admin.blocked-dates.index')
            ->with('status', 'Blocked date updated.');
    }

    /**
     * Remove a blocked date so bookings are allowed again.
     */
    public function destroy(BlockedDate $blockedDate): RedirectResponse
    {
        $dateLabel = $blockedDate->blocked_date->format('M d, Y');
        $blockedDate->delete();

        return redirect()->route('admin.blocked-dates.index')
            ->with('status', "Unblocked date {$dateLabel}.");
    }
}
