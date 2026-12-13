<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCottageRequest;
use App\Models\Cottage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CottageController extends Controller
{
    /**
     * Display all cottages for admin management.
     */
    public function index(): View
    {
        Gate::authorize('viewAny', Cottage::class);

        $cottages = Cottage::query()->latest()->get();

        return view('admin.cottages.index', [
            'cottages' => $cottages,
        ]);
    }

    /**
     * Show the form for creating a new cottage.
     */
    public function create(): View
    {
        Gate::authorize('create', Cottage::class);

        return view('admin.cottages.form', [
            'cottage' => null,
        ]);
    }

    /**
     * Store a newly created cottage.
     */
    public function store(StoreCottageRequest $request): RedirectResponse
    {
        Gate::authorize('create', Cottage::class);

        $name = $request->string('name')->trim()->toString();

        Cottage::query()->create([
            'name' => $name,
            'slug' => $this->generateUniqueSlug($name),
            'category' => $request->string('category')->toString(),
            'description' => $request->string('description')->trim()->toString(),
            'capacity' => $request->integer('capacity'),
            'day_rate' => $request->input('day_rate'),
            'overnight_rate' => $request->input('overnight_rate'),
            'amenities' => $this->parseAmenities($request->input('amenities')),
            'photos' => $this->storePhotos($request),
            'status' => $request->string('status')->toString(),
        ]);

        return redirect()->route('admin.cottages.index')
            ->with('status', "Cottage \"{$name}\" created.");
    }

    /**
     * Show the form for editing the specified cottage.
     */
    public function edit(Cottage $cottage): View
    {
        Gate::authorize('update', $cottage);

        return view('admin.cottages.form', [
            'cottage' => $cottage,
        ]);
    }

    /**
     * Update the specified cottage in storage.
     */
    public function update(StoreCottageRequest $request, Cottage $cottage): RedirectResponse
    {
        Gate::authorize('update', $cottage);

        $name = $request->string('name')->trim()->toString();

        $cottage->update([
            'name' => $name,
            'category' => $request->string('category')->toString(),
            'description' => $request->string('description')->trim()->toString(),
            'capacity' => $request->integer('capacity'),
            'day_rate' => $request->input('day_rate'),
            'overnight_rate' => $request->input('overnight_rate'),
            'amenities' => $this->parseAmenities($request->input('amenities')),
            'photos' => $this->storePhotos($request, $cottage->photos ?? []),
            'status' => $request->string('status')->toString(),
        ]);

        return redirect()->route('admin.cottages.index')
            ->with('status', "Cottage \"{$name}\" updated.");
    }

    /**
     * Remove the specified cottage if it has no bookings.
     */
    public function destroy(Cottage $cottage): RedirectResponse
    {
        Gate::authorize('delete', $cottage);

        if ($cottage->bookings()->exists()) {
            return back()->withErrors([
                'cottage' => 'Cannot delete a cottage with existing booking history. Set its status to Inactive instead.',
            ]);
        }

        $cottage->delete();

        return redirect()->route('admin.cottages.index')
            ->with('status', "Cottage \"{$cottage->name}\" deleted.");
    }

    /**
     * Parse comma-separated amenity tags into an array.
     *
     * @return array<int, string>
     */
    private function parseAmenities(?string $raw): array
    {
        if ($raw === null || trim($raw) === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $raw))));
    }

    /**
     * Store uploaded cottage images and return public URL paths for the gallery.
     *
     * @param  array<int, string>  $existingPhotos
     * @return array<int, string>
     */
    private function storePhotos(StoreCottageRequest $request, array $existingPhotos = []): array
    {
        foreach ($request->file('photos', []) as $photo) {
            $existingPhotos[] = 'storage/'.$photo->storePublicly('cottages', 'public');
        }

        return $existingPhotos;
    }

    /**
     * Generate a unique URL slug for a cottage.
     */
    private function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 1;

        while (Cottage::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
