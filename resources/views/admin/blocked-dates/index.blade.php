<x-app-layout title="Blocked Dates">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-sky-600 hover:text-sky-700">&larr; Admin Dashboard</a>
            <h1 class="mt-1 text-2xl font-semibold text-slate-900">Blocked Dates &amp; Maintenance</h1>
            <p class="mt-1 text-sm text-slate-600">Prevent guest bookings on specific cottages or across the whole resort.</p>
        </div>
    </div>

    <!-- Add Blocked Date Form -->
    <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-base font-semibold text-slate-900">Block a New Date</h2>
        <form method="POST" action="{{ route('admin.blocked-dates.store') }}" class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:items-end">
            @csrf

            <div>
                <label for="cottage_id" class="block text-xs font-semibold tracking-wide text-slate-600 uppercase">Scope / Cottage</label>
                <select id="cottage_id" name="cottage_id" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none">
                    <option value="">All Cottages (Resort-Wide)</option>
                    @foreach ($cottages as $cottage)
                        <option value="{{ $cottage->id }}" @selected((string) old('cottage_id') === (string) $cottage->id)>{{ $cottage->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="blocked_date" class="block text-xs font-semibold tracking-wide text-slate-600 uppercase">Date</label>
                <input
                    id="blocked_date"
                    name="blocked_date"
                    type="date"
                    min="{{ now()->toDateString() }}"
                    value="{{ old('blocked_date', now()->toDateString()) }}"
                    required
                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none"
                >
            </div>

            <div>
                <label for="reason" class="block text-xs font-semibold tracking-wide text-slate-600 uppercase">Reason (Optional)</label>
                <input
                    id="reason"
                    name="reason"
                    type="text"
                    value="{{ old('reason') }}"
                    placeholder="e.g., Cottage roof maintenance"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none"
                >
            </div>

            <button type="submit" class="rounded-xl bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700">
                + Block Date
            </button>
        </form>
    </section>

    <!-- Existing Blocked Dates Table -->
    <section class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-4">
            <h2 class="text-base font-semibold text-slate-900">Active Blocked Dates</h2>
        </div>

        @if ($blockedDates->isEmpty())
            <p class="p-8 text-center text-sm text-slate-500">No blocked dates scheduled.</p>
        @else
            <div class="divide-y divide-slate-100 lg:hidden">
                @foreach ($blockedDates as $blocked)
                    <article class="space-y-3 p-4">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">{{ $blocked->blocked_date->format('M d, Y') }}</p>
                            <span class="mt-1 inline-flex max-w-full rounded-full px-2 py-1 text-[11px] font-semibold {{ $blocked->cottage ? 'bg-sky-100 text-sky-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $blocked->cottage ? $blocked->cottage->name : 'All Cottages (Resort-Wide)' }}
                            </span>
                        </div>
                        <form method="POST" action="{{ route('admin.blocked-dates.update', $blocked) }}" class="grid gap-2 border-t border-slate-100 pt-3">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="cottage_id" value="{{ $blocked->cottage_id }}">
                            <label class="text-xs font-medium text-slate-600">Blocked date
                                <input type="date" name="blocked_date" value="{{ $blocked->blocked_date->toDateString() }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800">
                            </label>
                            <label class="text-xs font-medium text-slate-600">Reason
                                <input type="text" name="reason" value="{{ $blocked->reason }}" placeholder="Reason..." class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800">
                            </label>
                            <div class="flex flex-wrap gap-2">
                                <button type="submit" class="rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-sky-600">Update</button>
                                <button type="submit" form="unblock-{{ $blocked->id }}" class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50">Unblock</button>
                            </div>
                        </form>
                        <form id="unblock-{{ $blocked->id }}" method="POST" action="{{ route('admin.blocked-dates.destroy', $blocked) }}" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </article>
                @endforeach
            </div>

            <div class="hidden overflow-x-auto lg:block">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                        <tr>
                            <th class="px-6 py-3">Date &amp; Scope</th>
                            <th class="px-6 py-3">Reason</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($blockedDates as $blocked)
                            <tr>
                                <td class="px-6 py-4">
                                    <span class="block font-semibold text-slate-900">{{ $blocked->blocked_date->format('M d, Y') }}</span>
                                    <span class="mt-0.5 inline-flex rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $blocked->cottage ? 'bg-sky-100 text-sky-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $blocked->cottage ? $blocked->cottage->name : 'All Cottages (Resort-Wide)' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <form method="POST" action="{{ route('admin.blocked-dates.update', $blocked) }}" class="flex flex-wrap items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="cottage_id" value="{{ $blocked->cottage_id }}">
                                        <input
                                            type="date"
                                            name="blocked_date"
                                            value="{{ $blocked->blocked_date->toDateString() }}"
                                            required
                                            class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs text-slate-800"
                                        >
                                        <input
                                            type="text"
                                            name="reason"
                                            value="{{ $blocked->reason }}"
                                            placeholder="Reason..."
                                            class="w-48 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs text-slate-800"
                                        >
                                        <button type="submit" class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-sky-600">
                                            Update
                                        </button>
                                    </form>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form method="POST" action="{{ route('admin.blocked-dates.destroy', $blocked) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-50">
                                            Unblock
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</x-app-layout>
