<x-app-layout title="Manage Bookings">
    <div class="flex flex-col gap-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-sky-600 hover:text-sky-700">&larr; Admin Dashboard</a>
            <h1 class="mt-1 text-2xl font-semibold text-slate-900">All Cottage Bookings</h1>
        </div>
        <form method="GET" action="{{ route('admin.bookings.index') }}" class="flex flex-wrap items-center gap-2">
            <div class="relative flex-1 min-w-[250px]">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Search by code, guest, or cottage..."
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2 pl-10 text-sm placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-200"
                />
                <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <select name="status" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="">All Statuses</option>
                @foreach (\App\Enums\BookingStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected($statusFilter === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-600">Apply</button>
            @if ($search !== '' || $statusFilter !== '')
                <a href="{{ route('admin.bookings.index') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Clear All</a>
            @endif
        </form>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        @if ($bookings->isEmpty())
            <p class="p-8 text-center text-sm text-slate-500">
                {{ $search !== '' || $statusFilter !== '' ? 'No bookings found matching your search criteria.' : 'No bookings found.' }}
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                        <tr>
                            <th class="px-5 py-3">Code</th>
                            <th class="px-5 py-3">Guest</th>
                            <th class="px-5 py-3">Cottage</th>
                            <th class="px-5 py-3">Dates</th>
                            <th class="px-5 py-3">Total</th>
                            <th class="px-5 py-3">Update Status &amp; Payment</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($bookings as $booking)
                            <tr>
                                <td class="px-5 py-4 font-mono text-xs font-semibold text-slate-900">{{ $booking->booking_code }}</td>
                                <td class="px-5 py-4">
                                    <span class="block font-medium text-slate-900">{{ $booking->user->name }}</span>
                                    <span class="text-xs text-slate-500">{{ '@' . $booking->user->username }}</span>
                                </td>
                                <td class="px-5 py-4 text-slate-700">{{ $booking->cottage->name }}</td>
                                <td class="px-5 py-4 text-xs text-slate-600">
                                    <span class="block font-medium text-slate-800">{{ $booking->booking_type->label() }}</span>
                                    {{ $booking->check_in_date->format('M d, Y') }}
                                </td>
                                <td class="px-5 py-4 font-semibold text-slate-900">&#8369;{{ number_format((float) $booking->total_amount, 2) }}</td>
                                <td class="px-5 py-4">
                                    <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="flex flex-wrap items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                                            @foreach (\App\Enums\BookingStatus::cases() as $status)
                                                <option value="{{ $status->value }}" @selected($booking->status === $status)>{{ $status->label() }}</option>
                                            @endforeach
                                        </select>
                                        <select name="payment_status" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                                            @foreach (\App\Enums\PaymentStatus::cases() as $paymentStatus)
                                                <option value="{{ $paymentStatus->value }}" @selected($booking->payment_status === $paymentStatus)>{{ $paymentStatus->label() }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="rounded-lg bg-sky-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-sky-700">Save</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
