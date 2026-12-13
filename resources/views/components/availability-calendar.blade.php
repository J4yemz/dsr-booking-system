<section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" aria-labelledby="availability-calendar-title">
    <div class="flex flex-col gap-3 border-b border-slate-200 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <div>
            <h2 id="availability-calendar-title" class="text-base font-semibold text-slate-900">Cottage Availability</h2>
            <p class="mt-0.5 text-xs text-slate-500">Day-use availability by date. Overnight stays are checked across every night when booking.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route($calendarRoute, ['month' => $calendarMonth->subMonth()->format('Y-m')]) }}" aria-label="Previous month" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">&larr;</a>
            <span class="min-w-32 text-center text-sm font-semibold text-slate-900">{{ $calendarMonth->format('F Y') }}</span>
            <a href="{{ route($calendarRoute, ['month' => $calendarMonth->addMonth()->format('Y-m')]) }}" aria-label="Next month" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">&rarr;</a>
        </div>
    </div>

    <div class="grid grid-cols-7 border-b border-slate-200 bg-slate-50 text-center text-[10px] font-semibold uppercase tracking-wide text-slate-500 sm:text-xs">
        @foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $weekday)
            <div class="px-1 py-2 sm:px-3">{{ $weekday }}</div>
        @endforeach
    </div>

    @foreach ($availabilityWeeks as $week)
        <div class="grid grid-cols-7 border-b border-slate-100 last:border-b-0">
            @foreach ($week as $day)
                <div class="min-h-20 min-w-0 border-r border-slate-100 p-1 last:border-r-0 sm:min-h-28 sm:p-2">
                    @if ($day)
                        <details class="group">
                            <summary class="flex cursor-pointer list-none flex-col gap-1 rounded-md p-1 hover:bg-slate-50 sm:p-1.5">
                                <span class="text-xs font-semibold {{ $day['date']->isBefore(now()->startOfDay()) ? 'text-slate-400' : 'text-slate-900' }}">{{ $day['date']->format('j') }}</span>
                                <span class="text-[9px] leading-tight text-emerald-700 sm:text-[11px]">
                                    {{ $day['available_count'] }} open
                                </span>
                            </summary>
                            <ul class="mt-1 min-w-0 space-y-1 border-t border-slate-100 pt-1 text-[9px] leading-tight sm:text-[11px]">
                                @forelse ($day['cottages'] as $cottageAvailability)
                                    @php
                                        $statusLabel = match ($cottageAvailability['status']) {
                                            'available' => $cottageAvailability['is_past'] ? 'Past' : 'Available',
                                            'booked' => 'Booked',
                                            'blocked' => 'Blocked',
                                            default => 'Unavailable',
                                        };
                                        $statusClass = match ($cottageAvailability['status']) {
                                            'available' => $cottageAvailability['is_past'] ? 'text-slate-400' : 'text-emerald-700',
                                            'booked' => 'text-sky-700',
                                            'blocked' => 'text-amber-800',
                                            default => 'text-slate-500',
                                        };
                                    @endphp
                                    <li class="border-b border-slate-100 pb-1 last:border-0">
                                        <div class="flex min-w-0 items-start justify-between gap-1">
                                            <span class="min-w-0 wrap-break-word font-medium text-slate-800">{{ $cottageAvailability['name'] }}</span>
                                            <span class="shrink-0 font-semibold {{ $statusClass }}">{{ $statusLabel }}</span>
                                        </div>
                                        @if ($cottageAvailability['status'] === 'blocked')
                                            <p class="mt-0.5 wrap-break-word text-amber-800">{{ $cottageAvailability['reason'] ?: 'No reason provided.' }}</p>
                                        @elseif (! $isAdminCalendar && $cottageAvailability['status'] === 'available' && ! $cottageAvailability['is_past'])
                                            <a href="{{ route('bookings.create', ['cottage' => $cottageAvailability['slug'], 'check_in_date' => $day['date']->toDateString()]) }}" class="mt-0.5 inline-block font-semibold text-sky-700 underline underline-offset-2">Book this date</a>
                                        @endif
                                    </li>
                                @empty
                                    <li class="text-slate-500">No cottages listed.</li>
                                @endforelse
                            </ul>
                        </details>
                    @endif
                </div>
            @endforeach
        </div>
    @endforeach

    <div class="flex flex-wrap gap-x-5 gap-y-2 px-4 py-3 text-[11px] text-slate-600 sm:px-6">
        <span><span class="mr-1 inline-block h-2 w-2 rounded-full bg-emerald-600"></span>Available</span>
        <span><span class="mr-1 inline-block h-2 w-2 rounded-full bg-sky-600"></span>Booked</span>
        <span><span class="mr-1 inline-block h-2 w-2 rounded-full bg-amber-500"></span>Blocked</span>
        @if ($isAdminCalendar)
            <span><span class="mr-1 inline-block h-2 w-2 rounded-full bg-slate-400"></span>Unavailable cottage</span>
        @endif
    </div>
</section>