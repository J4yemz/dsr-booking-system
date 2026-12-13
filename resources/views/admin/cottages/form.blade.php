<x-app-layout title="{{ $cottage ? 'Edit Cottage' : 'Add Cottage' }}">
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('admin.cottages.index') }}" class="text-xs font-semibold text-sky-600 hover:text-sky-700">&larr; Back to Cottages</a>
        <h1 class="mt-2 text-2xl font-semibold text-slate-900">{{ $cottage ? "Edit {$cottage->name}" : 'Add New Cottage' }}</h1>

        <form
            method="POST"
            action="{{ $cottage ? route('admin.cottages.update', $cottage) : route('admin.cottages.store') }}"
            enctype="multipart/form-data"
            class="mt-6 space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8"
        >
            @csrf
            @if ($cottage)
                @method('PUT')
            @endif

            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700 uppercase">Cottage Name</label>
                <input id="name" name="name" type="text" value="{{ old('name', $cottage?->name) }}" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="category" class="block text-xs font-semibold text-slate-700 uppercase">Category</label>
                    <select id="category" name="category" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                        @foreach (['beachfront' => 'Beachfront', 'family' => 'Family Villa', 'cabana' => 'Cabana', 'pavilion' => 'Pavilion'] as $val => $label)
                            <option value="{{ $val }}" @selected(old('category', $cottage?->category) === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="capacity" class="block text-xs font-semibold text-slate-700 uppercase">Capacity</label>
                    <input id="capacity" name="capacity" type="number" min="1" value="{{ old('capacity', $cottage?->capacity ?? 6) }}" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label for="status" class="block text-xs font-semibold text-slate-700 uppercase">Status</label>
                    <select id="status" name="status" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                        @foreach (\App\Enums\CottageStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected(old('status', $cottage?->status?->value ?? 'available') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="day_rate" class="block text-xs font-semibold text-slate-700 uppercase">Day Rate (&#8369;)</label>
                    <input id="day_rate" name="day_rate" type="number" step="0.01" min="0" value="{{ old('day_rate', $cottage?->day_rate) }}" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="overnight_rate" class="block text-xs font-semibold text-slate-700 uppercase">Overnight Rate (&#8369;)</label>
                    <input id="overnight_rate" name="overnight_rate" type="number" step="0.01" min="0" value="{{ old('overnight_rate', $cottage?->overnight_rate) }}" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label for="amenities" class="block text-xs font-semibold text-slate-700 uppercase">Amenities (comma-separated)</label>
                <input id="amenities" name="amenities" type="text" value="{{ old('amenities', $cottage && is_array($cottage->amenities) ? implode(', ', $cottage->amenities) : '') }}" placeholder="Ocean View, Grill Nook, Wi-Fi" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-slate-700 uppercase">Description</label>
                <textarea id="description" name="description" rows="4" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('description', $cottage?->description) }}</textarea>
            </div>

            <div>
                <label for="photos" class="block text-xs font-semibold text-slate-700 uppercase">Cottage Photos</label>
                <input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-sky-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-sky-700">
                <p class="mt-1 text-xs text-slate-500">Upload up to 10 JPEG, PNG, or WebP images, up to 10 MB each. New images are added to the slideshow.</p>
                @if ($cottage?->photos)
                    <div class="mt-4 h-48 overflow-hidden rounded-xl">
                        @include('components.cottage-slideshow', ['photos' => $cottage->photos, 'title' => $cottage->name])
                    </div>
                @endif
            </div>

            <button type="submit" class="w-full rounded-xl bg-sky-600 px-5 py-3 text-sm font-semibold text-white hover:bg-sky-700">
                {{ $cottage ? 'Save Changes' : 'Create Cottage' }}
            </button>
        </form>
    </div>
</x-app-layout>
