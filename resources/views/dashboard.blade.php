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

    <section class="mt-8 rounded-2xl border border-slate-200 bg-white shadow-sm">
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
            <div class="overflow-x-auto">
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
        <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($cottages as $cottage)
                <div class="flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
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
