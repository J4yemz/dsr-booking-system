<x-app-layout title="Book a Cottage">
    <div class="mx-auto max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-sky-600 hover:text-sky-700">&larr; Back to My Bookings</a>
            <h1 class="mt-2 text-2xl font-semibold text-slate-900">Reserve a Beach Cottage</h1>
            <p class="mt-1 text-sm text-slate-600">Choose your cottage, stay type, and dates. Totals are calculated automatically.</p>
        </div>

        <form method="POST" action="{{ route('bookings.store') }}" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @csrf

            <div>
                <label for="cottage_id" class="block text-xs font-semibold tracking-wide text-slate-700 uppercase">Cottage</label>
                <select
                    id="cottage_id"
                    name="cottage_id"
                    required
                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none"
                >
                    @foreach ($cottages as $cottage)
                        <option
                            value="{{ $cottage->id }}"
                            data-day-rate="{{ $cottage->day_rate }}"
                            data-night-rate="{{ $cottage->overnight_rate }}"
                            data-capacity="{{ $cottage->capacity }}"
                            @selected((int) old('cottage_id', $selectedCottage?->id) === $cottage->id)
                        >
                            {{ $cottage->name }} (Max {{ $cottage->capacity }} guests — Day &#8369;{{ number_format((float) $cottage->day_rate, 0) }} / Night &#8369;{{ number_format((float) $cottage->overnight_rate, 0) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <section id="blocked-dates-panel" class="rounded-xl border border-amber-200 bg-amber-50 p-4" @if ($blockedDates->isEmpty()) hidden @endif>
                <h2 class="text-sm font-semibold text-amber-950">Blocked dates for this cottage</h2>
                <ul class="mt-2 space-y-2 text-sm text-amber-900">
                    @foreach ($blockedDates as $blockedDate)
                        <li data-blocked-cottage="{{ $blockedDate->cottage_id ?? 'all' }}" @class(['hidden' => $blockedDate->cottage_id !== null && $blockedDate->cottage_id !== $selectedCottage?->id])>
                            <span class="font-semibold">{{ $blockedDate->blocked_date->format('M d, Y') }}</span>
                            <span>({{ $blockedDate->cottage?->name ?? 'All cottages' }}): {{ $blockedDate->reason ?: 'No reason provided by resort administration.' }}</span>
                        </li>
                    @endforeach
                </ul>
                <p id="blocked-dates-empty" class="mt-2 hidden text-sm text-amber-900">No upcoming blocked dates for the selected cottage.</p>
            </section>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="booking_type" class="block text-xs font-semibold tracking-wide text-slate-700 uppercase">Stay Type</label>
                    <select
                        id="booking_type"
                        name="booking_type"
                        required
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none"
                    >
                        <option value="day_use" @selected(old('booking_type', $defaultType) === 'day_use')>Day Use (8:00 AM – 5:00 PM)</option>
                        <option value="overnight" @selected(old('booking_type', $defaultType) === 'overnight')>Overnight Stay</option>
                    </select>
                </div>

                <div>
                    <label for="guests_count" class="block text-xs font-semibold tracking-wide text-slate-700 uppercase">Guests</label>
                    <input
                        id="guests_count"
                        name="guests_count"
                        type="number"
                        min="1"
                        max="50"
                        value="{{ old('guests_count', 2) }}"
                        required
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none"
                    >
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="check_in_date" class="block text-xs font-semibold tracking-wide text-slate-700 uppercase">Check-in Date</label>
                    <input
                        id="check_in_date"
                        name="check_in_date"
                        type="date"
                        min="{{ now()->toDateString() }}"
                        value="{{ old('check_in_date', $defaultDate) }}"
                        required
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none"
                    >
                </div>

                <div id="checkout-wrapper">
                    <label for="check_out_date" class="block text-xs font-semibold tracking-wide text-slate-700 uppercase">Check-out Date</label>
                    <input
                        id="check_out_date"
                        name="check_out_date"
                        type="date"
                        min="{{ now()->addDay()->toDateString() }}"
                        value="{{ old('check_out_date', now()->addDay()->toDateString()) }}"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none"
                    >
                </div>
            </div>

            <div>
                <label for="special_requests" class="block text-xs font-semibold tracking-wide text-slate-700 uppercase">Special Requests (Optional)</label>
                <textarea
                    id="special_requests"
                    name="special_requests"
                    rows="3"
                    placeholder="e.g., Extra grill coal or early parking arrival"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none"
                >{{ old('special_requests') }}</textarea>
            </div>

            <div class="rounded-xl bg-slate-50 p-4 text-sm">
                <div class="flex justify-between text-slate-600">
                    <span>Estimated Total</span>
                    <span id="booking-estimate" class="text-lg font-bold text-sky-700">&#8369;0.00</span>
                </div>
            </div>

            <button
                type="submit"
                class="w-full rounded-xl bg-sky-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700"
            >
                Submit Cottage Reservation
            </button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const cottageSelect = document.getElementById('cottage_id');
            const typeSelect = document.getElementById('booking_type');
            const checkInInput = document.getElementById('check_in_date');
            const checkOutInput = document.getElementById('check_out_date');
            const checkOutWrapper = document.getElementById('checkout-wrapper');
            const estimateEl = document.getElementById('booking-estimate');
            const blockedDatesPanel = document.getElementById('blocked-dates-panel');
            const blockedDateRows = [...document.querySelectorAll('[data-blocked-cottage]')];
            const blockedDatesEmpty = document.getElementById('blocked-dates-empty');

            function updateBlockedDates() {
                let visibleRows = 0;

                blockedDateRows.forEach((row) => {
                    const appliesToCottage = row.dataset.blockedCottage === 'all'
                        || row.dataset.blockedCottage === cottageSelect.value;

                    row.classList.toggle('hidden', !appliesToCottage);
                    visibleRows += appliesToCottage ? 1 : 0;
                });

                blockedDatesEmpty?.classList.toggle('hidden', visibleRows > 0);
                blockedDatesPanel?.classList.toggle('hidden', blockedDateRows.length === 0);
            }

            function updateEstimate() {
                const option = cottageSelect.options[cottageSelect.selectedIndex];
                const dayRate = Number(option?.dataset.dayRate || 0);
                const nightRate = Number(option?.dataset.nightRate || 0);
                const isOvernight = typeSelect.value === 'overnight';

                checkOutWrapper.classList.toggle('opacity-50', !isOvernight);
                checkOutInput.disabled = !isOvernight;

                let total = dayRate;
                if (isOvernight) {
                    const start = new Date(checkInInput.value);
                    const end = new Date(checkOutInput.value);
                    const diffDays = Math.max(1, Math.round((end - start) / (1000 * 60 * 60 * 24)) || 1);
                    total = nightRate * diffDays;
                }

                estimateEl.textContent = `\u20B1${total.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
            }

            cottageSelect?.addEventListener('change', updateEstimate);
            cottageSelect?.addEventListener('change', updateBlockedDates);
            typeSelect?.addEventListener('change', updateEstimate);
            checkInInput?.addEventListener('change', updateEstimate);
            checkOutInput?.addEventListener('change', updateEstimate);
            updateBlockedDates();
            updateEstimate();
        });
    </script>
</x-app-layout>
