<x-app-layout title="My Bookings">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <span class="text-xs font-semibold tracking-wider text-sky-600 uppercase">Guest Portal</span>
            <h1 class="mt-1 text-2xl font-semibold text-slate-900">Welcome, {{ $user->name }}</h1>
            <p class="text-sm text-slate-600">Signed in as <span class="font-medium text-slate-800">{{ $user->username }}</span></p>
        </div>
        <a href="{{ route('bookings.create') }}" class="inline-flex items-center justify-center rounded-xl bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700">
            + New Cottage Booking
        </a>
    </div>

    <div class="mt-6">
        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-col items-stretch gap-2 sm:flex-row sm:items-center">
            <div class="relative w-full max-w-md flex-1">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Search bookings by code or cottage name..."
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 pl-10 text-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-200"
                />
                <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-sky-600">Search</button>
            @if ($search !== '')
                <a href="{{ route('dashboard') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Clear</a>
            @endif
        </form>
    </div>

    @include('components.availability-calendar', compact('availabilityWeeks', 'calendarMonth', 'calendarRoute', 'isAdminCalendar'))

    <section class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-4">
            <h2 class="text-base font-semibold text-slate-900">My Cottage Reservations</h2>
        </div>

        @if ($bookings->isEmpty())
            <div class="p-8 text-center">
                <p class="text-sm text-slate-600">You don't have any cottage bookings yet.</p>
                <a href="{{ route('bookings.create') }}" class="mt-4 inline-flex rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-600">
                    Book Your First Cottage
                </a>
            </div>
        @else
            <div class="divide-y divide-slate-100 lg:hidden">
                @foreach ($bookings as $booking)
                    <article class="space-y-3 p-4">
                        <div class="flex min-w-0 items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="wrap-break-word font-mono text-xs font-semibold text-slate-900">{{ $booking->booking_code }}</p>
                                <p class="mt-1 wrap-break-word text-sm font-medium text-slate-900">{{ $booking->cottage->name }}</p>
                                <p class="mt-1 text-xs text-slate-600">{{ $booking->booking_type->label() }}</p>
                            </div>
                            <span class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-semibold
                                {{ match ($booking->status->value) {
                                    'confirmed' => 'bg-emerald-100 text-emerald-800',
                                    'checked_in' => 'bg-sky-100 text-sky-800',
                                    'completed' => 'bg-slate-200 text-slate-800',
                                    'cancelled' => 'bg-rose-100 text-rose-800',
                                    default => 'bg-amber-100 text-amber-800',
                                } }}">{{ $booking->status->label() }}</span>
                        </div>

                        <dl class="grid grid-cols-2 gap-x-3 gap-y-2 border-t border-slate-100 pt-3 text-xs">
                            <div>
                                <dt class="text-slate-500">Stay dates</dt>
                                <dd class="font-medium text-slate-800">{{ $booking->check_in_date->format('M d, Y') }}@if ($booking->check_out_date->ne($booking->check_in_date)) – {{ $booking->check_out_date->format('M d, Y') }}@endif</dd>
                            </div>
                            <div>
                                <dt class="text-slate-500">Guests</dt>
                                <dd class="font-medium text-slate-800">{{ $booking->guests_count }}</dd>
                            </div>
                            <div class="col-span-2">
                                <dt class="text-slate-500">Total</dt>
                                <dd class="font-semibold text-slate-900">&#8369;{{ number_format((float) $booking->total_amount, 2) }}</dd>
                            </div>
                        </dl>

                        <div class="border-t border-slate-100 pt-3">
                            @if (in_array($booking->status->value, ['pending', 'confirmed'], true))
                                <form method="POST" action="{{ route('bookings.cancel', $booking) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="w-full rounded-lg border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50">Cancel Booking</button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400">No action available</span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="hidden overflow-x-auto lg:block">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                        <tr>
                            <th class="px-6 py-3">Code</th>
                            <th class="px-6 py-3">Cottage</th>
                            <th class="px-6 py-3">Stay</th>
                            <th class="px-6 py-3">Guests</th>
                            <th class="px-6 py-3">Total</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($bookings as $booking)
                            <tr>
                                <td class="px-6 py-4 font-mono text-xs font-semibold text-slate-900">{{ $booking->booking_code }}</td>
                                <td class="px-6 py-4 font-medium text-slate-900">{{ $booking->cottage->name }}</td>
                                <td class="px-6 py-4 text-slate-600">
                                    <span class="block font-medium text-slate-800">{{ $booking->booking_type->label() }}</span>
                                    <span class="text-xs">{{ $booking->check_in_date->format('M d, Y') }}@if ($booking->check_out_date->ne($booking->check_in_date)) – {{ $booking->check_out_date->format('M d, Y') }}@endif</span>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $booking->guests_count }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-900">&#8369;{{ number_format((float) $booking->total_amount, 2) }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold
                                        {{ match ($booking->status->value) {
                                            'confirmed' => 'bg-emerald-100 text-emerald-800',
                                            'checked_in' => 'bg-sky-100 text-sky-800',
                                            'completed' => 'bg-slate-200 text-slate-800',
                                            'cancelled' => 'bg-rose-100 text-rose-800',
                                            default => 'bg-amber-100 text-amber-800',
                                        } }}">
                                        {{ $booking->status->label() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if (in_array($booking->status->value, ['pending', 'confirmed'], true))
                                        <form method="POST" action="{{ route('bookings.cancel', $booking) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-50">
                                                Cancel
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="mt-10">
        <h2 class="text-lg font-semibold text-slate-900">Available Cottages</h2>
        @if ($search !== '' && $cottages->isEmpty())
            <p class="mt-4 text-sm text-slate-500">No cottages found matching "{{ $search }}".</p>
        @endif
        <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($cottages as $cottage)
                <div class="flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="-mx-5 -mt-5 mb-4 h-40 overflow-hidden rounded-t-2xl">
                        @include('components.cottage-slideshow', ['photos' => $cottage->photos, 'title' => $cottage->name])
                    </div>
                    <span class="w-fit rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-semibold text-sky-800 capitalize">{{ $cottage->category }}</span>
                    <h3 class="mt-3 text-base font-semibold text-slate-900">{{ $cottage->name }}</h3>
                    <p class="mt-1 text-xs text-slate-500">Up to {{ $cottage->capacity }} guests</p>
                    <div class="mt-4 space-y-1 text-xs text-slate-600">
                        <p>Day Use: <span class="font-semibold text-slate-900">&#8369;{{ number_format((float) $cottage->day_rate, 2) }}</span></p>
                        <p>Overnight: <span class="font-semibold text-slate-900">&#8369;{{ number_format((float) $cottage->overnight_rate, 2) }}</span></p>
                    </div>
                    <a
                        href="{{ route('bookings.create', ['cottage' => $cottage->slug]) }}"
                        class="mt-5 inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-sky-600"
                    >
                        Book This Cottage
                    </a>
                </div>
            @endforeach
        </div>
    </section>
</x-app-layout>
