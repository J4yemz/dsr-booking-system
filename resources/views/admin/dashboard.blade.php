<x-app-layout title="Admin Dashboard">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <span class="text-xs font-semibold tracking-wider text-teal-600 uppercase">Admin Console</span>
            <h1 class="mt-1 text-2xl font-semibold text-slate-900">Resort Operations Overview</h1>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.cottages.index') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Manage Cottages
            </a>
            <a href="{{ route('admin.blocked-dates.index') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Blocked Dates
            </a>
            <a href="{{ route('admin.bookings.index') }}" class="rounded-xl bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700">
                Manage Bookings
            </a>
        </div>
    </div>

    <div class="mt-6">
        <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-col items-stretch gap-2 sm:flex-row sm:items-center">
            <div class="relative w-full max-w-md flex-1">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Search bookings by code, guest, or cottage..."
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 pl-10 text-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-200"
                />
                <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-sky-600">Search</button>
            @if ($search !== '')
                <a href="{{ route('admin.dashboard') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Clear</a>
            @endif
        </form>
    </div>

    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Cottages</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $stats['cottages_count'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Pending Approval</p>
            <p class="mt-2 text-2xl font-bold text-amber-600">{{ $stats['pending_bookings'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Confirmed</p>
            <p class="mt-2 text-2xl font-bold text-emerald-600">{{ $stats['confirmed_bookings'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Registered Guests</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $stats['registered_guests'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Paid Revenue</p>
            <p class="mt-2 text-2xl font-bold text-sky-700">&#8369;{{ number_format($stats['paid_revenue'], 2) }}</p>
        </div>
    </div>

    @include('components.availability-calendar', compact('availabilityWeeks', 'calendarMonth', 'calendarRoute', 'isAdminCalendar'))

    <section class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
            <h2 class="text-base font-semibold text-slate-900">Recent Cottage Bookings</h2>
            <a href="{{ route('admin.bookings.index') }}" class="text-xs font-semibold text-sky-600 hover:text-sky-700">View all &rarr;</a>
        </div>

        @if ($recentBookings->isEmpty())
            <p class="p-6 text-sm text-slate-500">{{ $search !== '' ? 'No bookings found matching "' . $search . '".' : 'No bookings recorded yet.' }}</p>
        @else
            <div class="divide-y divide-slate-100 lg:hidden">
                @foreach ($recentBookings as $booking)
                    <article class="space-y-3 p-4">
                        <div class="flex min-w-0 items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="break-all font-mono text-xs font-semibold text-slate-900">{{ $booking->booking_code }}</p>
                                <p class="mt-1 wrap-break-word text-sm font-medium text-slate-900">{{ $booking->user->name }}</p>
                                <p class="wrap-break-word text-xs text-slate-500">{{ '@' . $booking->user->username }}</p>
                            </div>
                            <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-semibold uppercase text-slate-700">{{ $booking->status->label() }}</span>
                        </div>
                        <dl class="grid grid-cols-2 gap-x-3 gap-y-2 border-t border-slate-100 pt-3 text-xs">
                            <div class="min-w-0">
                                <dt class="text-slate-500">Cottage</dt>
                                <dd class="wrap-break-word font-medium text-slate-800">{{ $booking->cottage->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-500">Date</dt>
                                <dd class="font-medium text-slate-800">{{ $booking->check_in_date->format('M d, Y') }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-500">Amount</dt>
                                <dd class="font-semibold text-slate-900">&#8369;{{ number_format((float) $booking->total_amount, 2) }}</dd>
                            </div>
                        </dl>
                    </article>
                @endforeach
            </div>

            <div class="hidden overflow-x-auto lg:block">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                        <tr>
                            <th class="px-6 py-3">Code</th>
                            <th class="px-6 py-3">Guest</th>
                            <th class="px-6 py-3">Cottage</th>
                            <th class="px-6 py-3">Dates</th>
                            <th class="px-6 py-3">Amount</th>
                            <th class="px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($recentBookings as $booking)
                            <tr>
                                <td class="px-6 py-4 font-mono text-xs font-semibold text-slate-900">{{ $booking->booking_code }}</td>
                                <td class="px-6 py-4 text-slate-700">{{ $booking->user->name }} ({{ $booking->user->username }})</td>
                                <td class="px-6 py-4 font-medium text-slate-900">{{ $booking->cottage->name }}</td>
                                <td class="px-6 py-4 text-xs text-slate-600">{{ $booking->check_in_date->format('M d, Y') }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-900">&#8369;{{ number_format((float) $booking->total_amount, 2) }}</td>
                                <td class="px-6 py-4 text-xs font-semibold uppercase text-slate-700">{{ $booking->status->label() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</x-app-layout>
