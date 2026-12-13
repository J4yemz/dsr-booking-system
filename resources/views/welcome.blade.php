<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'DSR Beach Resort') }} — Beachfront Cottage Booking</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased selection:bg-sky-200 selection:text-slate-900">
        <!-- Top Announcement Bar -->
        <div class="bg-slate-900 px-4 py-2 text-center text-xs font-medium tracking-wide text-sky-100">
            Day-Use (8:00 AM – 5:00 PM) &amp; Overnight Cottage Stays Open Daily &bull; Instant Online Slot Preview
        </div>

        <!-- Header / Navigation -->
        <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur-md">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between py-4">
                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-sky-500 to-teal-600 text-white shadow-sm">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 16c1.5 1.2 3 1.2 4.5 0s3-1.2 4.5 0 3 1.2 4.5 0 3-1.2 4.5 0" />
                            <path d="M2 20c1.5 1.2 3 1.2 4.5 0s3-1.2 4.5 0 3 1.2 4.5 0 3-1.2 4.5 0" />
                            <path d="M12 3v5" />
                            <path d="M5.6 5.6l3.5 3.5" />
                            <path d="M18.4 5.6l-3.5 3.5" />
                            <path d="M8 12a4 4 0 0 1 8 0" />
                        </svg>
                    </span>
                    <div>
                        <span class="block text-base font-semibold tracking-tight text-slate-900">DSR Beach Resort</span>
                        <span class="block text-xs text-slate-500">Coastal Cottage Reservations</span>
                    </div>
                </a>

                <nav class="hidden items-center gap-8 text-sm font-medium text-slate-600 md:flex">
                    <a href="#cottages" class="transition hover:text-sky-600">Cottages</a>
                    <a href="#amenities" class="transition hover:text-sky-600">Amenities</a>
                    <a href="#how-it-works" class="transition hover:text-sky-600">How It Works</a>
                    <a href="#reviews" class="transition hover:text-sky-600">Guest Reviews</a>
                </nav>

                <div class="hidden items-center gap-3 md:flex">
                    @if (Route::has('login'))
                        @auth
                            <a
                                href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                                class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700"
                            >
                                {{ auth()->user()->isAdmin() ? 'Admin Dashboard' : 'My Bookings' }}
                            </a>
                            <a href="{{ route('profile.edit') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100">Profile</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">
                                    Log out
                                </button>
                            </form>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-slate-900"
                            >
                                Log in
                            </a>
                            @if (Route::has('register'))
                                <a
                                    href="{{ route('register') }}"
                                    class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700"
                                >
                                    Create Account
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>

                <button
                    type="button"
                    id="mobile-menu-toggle"
                    class="grid h-10 w-10 place-items-center rounded-lg border border-slate-300 text-slate-700 transition hover:bg-slate-100 md:hidden"
                    aria-label="Open navigation menu"
                    aria-expanded="false"
                    aria-controls="mobile-menu"
                >
                    <svg data-menu-open-icon class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg data-menu-close-icon class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="m6 6 12 12M18 6 6 18" />
                    </svg>
                </button>
                </div>

                <div id="mobile-menu" class="hidden border-t border-slate-200 py-4 md:hidden">
                    <nav class="grid gap-1 text-sm font-medium text-slate-700" aria-label="Mobile navigation">
                        <a href="#cottages" class="rounded-lg px-3 py-2.5 hover:bg-slate-100">Cottages</a>
                        <a href="#amenities" class="rounded-lg px-3 py-2.5 hover:bg-slate-100">Amenities</a>
                        <a href="#how-it-works" class="rounded-lg px-3 py-2.5 hover:bg-slate-100">How It Works</a>
                        <a href="#reviews" class="rounded-lg px-3 py-2.5 hover:bg-slate-100">Guest Reviews</a>
                    </nav>
                    @if (Route::has('login'))
                        <div class="mt-3 flex flex-wrap gap-2 border-t border-slate-200 pt-3">
                            @auth
                                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="rounded-lg bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white">
                                    {{ auth()->user()->isAdmin() ? 'Admin Dashboard' : 'My Bookings' }}
                                </a>
                                <a href="{{ route('profile.edit') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700">Profile</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Log out</button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="rounded-lg bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white">Create Account</a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>
            </div>
        </header>

        <main>
            <!-- Hero Section -->
            <section class="relative overflow-hidden bg-gradient-to-b from-sky-950 via-sky-900 to-teal-800 text-white">
                <!-- Decorative Coastal Glow -->
                <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                    <div class="absolute -top-24 right-0 h-96 w-96 rounded-full bg-amber-400/15 blur-3xl"></div>
                    <div class="absolute bottom-0 -left-24 h-96 w-96 rounded-full bg-teal-400/20 blur-3xl"></div>
                </div>

                <div class="relative mx-auto max-w-7xl px-4 pt-14 pb-20 sm:px-6 lg:px-8 lg:pt-20 lg:pb-24">
                    <div class="grid items-center gap-12 lg:grid-cols-12">
                        <div class="lg:col-span-7">
                            <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-medium text-sky-100 backdrop-blur-sm">
                                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                                Private Shorefront &bull; Direct Cottage Booking
                            </div>

                            <h1 class="mt-6 text-4xl font-semibold tracking-tight text-white sm:text-5xl lg:text-6xl lg:leading-[1.08]">
                                Wake Up to Ocean Breezes in Your Private Beach Cottage
                            </h1>

                            <p class="mt-5 max-w-2xl text-base leading-relaxed text-sky-100/90 sm:text-lg">
                                Escape to crystal-clear waters and shaded beachfront nipa huts, family villas, and sunset cabanas. Check cottage capacity, compare day-use and overnight rates, and reserve your shoreline retreat in minutes.
                            </p>

                            <div class="mt-8 flex flex-wrap items-center gap-4">
                                <a
                                    href="#cottages"
                                    class="inline-flex items-center gap-2 rounded-xl bg-amber-400 px-6 py-3.5 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/20 transition hover:bg-amber-300"
                                >
                                    Explore Cottages
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                                <a
                                    href="#how-it-works"
                                    class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-6 py-3.5 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/20"
                                >
                                    See How Booking Works
                                </a>
                            </div>

                            <dl class="mt-10 grid grid-cols-3 gap-6 border-t border-white/15 pt-8 sm:max-w-lg">
                                <div>
                                    <dt class="text-xs font-medium text-sky-200/80">Beachfront Units</dt>
                                    <dd class="mt-1 text-2xl font-semibold text-white">12 Cottages</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-sky-200/80">Flexible Stays</dt>
                                    <dd class="mt-1 text-2xl font-semibold text-white">Day &amp; Night</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-sky-200/80">Guest Rating</dt>
                                    <dd class="mt-1 text-2xl font-semibold text-amber-300">4.9 / 5.0</dd>
                                </div>
                            </dl>
                        </div>

                        <div class="lg:col-span-5">
                            <div class="relative min-h-105 overflow-hidden rounded-3xl border border-white/20 shadow-2xl sm:min-h-130">
                                <img src="{{ asset('cottages/hero.jpg') }}" alt="Beachfront seating beneath leafy trees beside the ocean" class="absolute inset-0 h-full w-full object-cover object-center">
                                <div class="absolute inset-0 bg-linear-to-t from-slate-950/75 via-slate-950/5 to-transparent"></div>
                                <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-4 p-5 text-white sm:p-7">
                                    <div>
                                        <p class="text-xs font-semibold tracking-wider text-amber-300 uppercase">DSR Beach Resort</p>
                                        <p class="mt-1 text-lg font-semibold">Your place by the shore</p>
                                    </div>
                                    <span class="shrink-0 rounded-lg bg-white/15 px-3 py-2 text-right backdrop-blur-sm">
                                        <span class="block text-[11px] text-white/75">Entrance:</span>
                                        <span class="text-base font-bold">&#8369;200</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Wave Divider -->
                <div class="relative -mb-px text-slate-50">
                    <svg class="h-10 w-full sm:h-14" preserveAspectRatio="none" viewBox="0 0 1440 54" fill="currentColor" aria-hidden="true">
                        <path d="M0 22L60 27.3C120 32.7 240 43.3 360 44.8C480 46.3 600 38.7 720 30.8C840 23 960 15 1080 16.5C1200 18 1320 29 1380 34.5L1440 40V54H1380C1320 54 1200 54 1080 54C960 54 840 54 720 54C600 54 480 54 360 54C240 54 120 54 60 54H0V22Z" />
                    </svg>
                </div>
            </section>

            <!-- Quick Availability Search Bar -->
            <section id="availability" class="relative z-10 mx-auto -mt-8 max-w-6xl px-4 sm:px-6 lg:px-8">
                <form id="availability-form" class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xl shadow-slate-900/5 sm:grid-cols-2 lg:grid-cols-5 lg:items-end lg:p-6">
                    <div>
                        <label for="search-stay-type" class="block text-xs font-semibold tracking-wide text-slate-600 uppercase">Stay Type</label>
                        <select id="search-stay-type" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm font-medium text-slate-800 focus:border-sky-500 focus:bg-white focus:outline-none">
                            <option value="day_use">Day Use (8AM – 5PM)</option>
                            <option value="overnight">Overnight Stay</option>
                        </select>
                    </div>

                    <div>
                        <label for="search-check-in" class="block text-xs font-semibold tracking-wide text-slate-600 uppercase">Check-in Date</label>
                        <input id="search-check-in" type="date" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm font-medium text-slate-800 focus:border-sky-500 focus:bg-white focus:outline-none" />
                    </div>

                    <div>
                        <label for="search-guests" class="block text-xs font-semibold tracking-wide text-slate-600 uppercase">Guests</label>
                        <select id="search-guests" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm font-medium text-slate-800 focus:border-sky-500 focus:bg-white focus:outline-none">
                            <option value="2">1 – 2 Guests</option>
                            <option value="4">3 – 4 Guests</option>
                            <option value="6" selected>5 – 6 Guests</option>
                            <option value="10">7 – 10 Guests</option>
                            <option value="16">11 – 16 Guests</option>
                        </select>
                    </div>

                    <div>
                        <label for="search-category" class="block text-xs font-semibold tracking-wide text-slate-600 uppercase">Cottage Style</label>
                        <select id="search-category" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm font-medium text-slate-800 focus:border-sky-500 focus:bg-white focus:outline-none">
                            <option value="all">All Cottages</option>
                            <option value="beachfront">Beachfront</option>
                            <option value="family">Family Villa</option>
                            <option value="cabana">Cabana</option>
                            <option value="pavilion">Pavilion</option>
                        </select>
                    </div>

                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700 focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 focus:outline-none"
                    >
                        Check Availability
                    </button>
                </form>
                <p id="availability-feedback" class="mt-3 hidden text-center text-sm font-medium text-teal-700"></p>
            </section>

            <!-- Cottages Catalog Section -->
            <section id="cottages" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
                <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                    <div>
                        <span class="text-xs font-semibold tracking-widest text-sky-600 uppercase">Handpicked Shorefront Stays</span>
                        <h2 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">Choose Your Beach Cottage</h2>
                        <p class="mt-2 max-w-2xl text-sm text-slate-600 sm:text-base">
                            Every cottage includes dedicated shore access, shaded seating, and clean restroom facilities. Select a unit to preview availability and rates.
                        </p>
                    </div>

                    <!-- Category Filter Pills -->
                    <div class="flex flex-wrap gap-2" role="group" aria-label="Filter cottages by style">
                        <button type="button" data-filter="all" class="filter-btn rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition">All</button>
                        <button type="button" data-filter="beachfront" class="filter-btn rounded-full border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:border-sky-500 hover:text-sky-600">Beachfront</button>
                        <button type="button" data-filter="family" class="filter-btn rounded-full border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:border-sky-500 hover:text-sky-600">Family Villa</button>
                        <button type="button" data-filter="cabana" class="filter-btn rounded-full border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:border-sky-500 hover:text-sky-600">Cabana</button>
                        <button type="button" data-filter="pavilion" class="filter-btn rounded-full border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:border-sky-500 hover:text-sky-600">Pavilion</button>
                    </div>
                </div>

                <div id="cottage-grid" class="mt-10 grid gap-8 md:grid-cols-2 lg:grid-cols-4">
                    @php
                        $categoryStyles = [
                            'beachfront' => 'from-sky-500 to-teal-500',
                            'family' => 'from-teal-600 to-emerald-500',
                            'cabana' => 'from-amber-500 to-orange-500',
                            'pavilion' => 'from-cyan-700 to-sky-600',
                        ];
                    @endphp

                    @if (isset($cottages) && $cottages->isNotEmpty())
                        @foreach ($cottages as $cottage)
                            <article data-category="{{ $cottage->category }}" data-capacity="{{ $cottage->capacity }}" class="cottage-card group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                                <div class="relative h-48 text-white">
                                    @include('components.cottage-slideshow', ['photos' => $cottage->photos, 'title' => $cottage->name])
                                    <div class="pointer-events-none absolute inset-x-0 top-0 flex items-center justify-between bg-gradient-to-b from-slate-950/70 to-transparent p-4">
                                        <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold capitalize backdrop-blur-sm">{{ $cottage->category === 'family' ? 'Family Villa' : $cottage->category }}</span>
                                        <span class="rounded-full bg-emerald-400/90 px-2.5 py-0.5 text-[11px] font-semibold text-slate-950">{{ $cottage->status->label() }}</span>
                                    </div>
                                    <div class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/75 to-transparent px-5 pb-4 pt-10">
                                        <p class="text-xs text-white/85">Up to {{ $cottage->capacity }} guests</p>
                                        <h3 class="mt-1 text-xl font-semibold">{{ $cottage->name }}</h3>
                                    </div>
                                </div>
                                <div class="flex flex-1 flex-col p-5">
                                    <p class="text-sm leading-relaxed text-slate-600">
                                        {{ $cottage->description }}
                                    </p>
                                    <div class="mt-4 flex flex-wrap gap-1.5 text-xs text-slate-600">
                                        <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium">Up to {{ $cottage->capacity }} guests</span>
                                        @foreach (array_slice($cottage->amenities ?? [], 0, 2) as $amenity)
                                            <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium">{{ $amenity }}</span>
                                        @endforeach
                                    </div>
                                    <div class="mt-auto pt-5">
                                        <div class="flex items-baseline justify-between border-t border-slate-100 pt-4">
                                            <div>
                                                <span class="block text-xs text-slate-500">Day Use</span>
                                                <span class="text-lg font-bold text-slate-900">&#8369;{{ number_format((float) $cottage->day_rate, 0) }}</span>
                                            </div>
                                            <div class="text-right">
                                                <span class="block text-xs text-slate-500">Overnight</span>
                                                <span class="text-sm font-semibold text-sky-700">&#8369;{{ number_format((float) $cottage->overnight_rate, 0) }} / night</span>
                                            </div>
                                        </div>
                                        <button
                                            type="button"
                                            data-slug="{{ $cottage->slug }}"
                                            data-cottage="{{ $cottage->name }}"
                                            data-day-rate="{{ $cottage->day_rate }}"
                                            data-night-rate="{{ $cottage->overnight_rate }}"
                                            data-capacity="{{ $cottage->capacity }}"
                                            class="reserve-btn mt-4 w-full rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-600"
                                        >
                                            Reserve Cottage
                                        </button>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    @else
                        <article data-category="beachfront" data-capacity="6" class="cottage-card group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                            <div class="relative h-48 bg-gradient-to-br from-sky-500 to-teal-500 p-5 text-white">
                                <div class="flex items-center justify-between">
                                    <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold backdrop-blur-sm">Beachfront</span>
                                    <span class="rounded-full bg-emerald-400/90 px-2.5 py-0.5 text-[11px] font-semibold text-slate-950">Available</span>
                                </div>
                                <div class="mt-8">
                                    <p class="text-xs text-sky-100">Steps from the shoreline</p>
                                    <h3 class="mt-1 text-xl font-semibold">Coral Cove Cottage</h3>
                                </div>
                            </div>
                            <div class="flex flex-1 flex-col p-5">
                                <p class="text-sm leading-relaxed text-slate-600">
                                    Open-air nipa cottage with unobstructed ocean views, hammock deck, and private charcoal grill nook.
                                </p>
                                <div class="mt-auto pt-5">
                                    <button
                                        type="button"
                                        data-slug="coral-cove-cottage"
                                        data-cottage="Coral Cove Cottage"
                                        data-day-rate="2500"
                                        data-night-rate="4800"
                                        data-capacity="6"
                                        class="reserve-btn mt-4 w-full rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-600"
                                    >
                                        Reserve Cottage
                                    </button>
                                </div>
                            </div>
                        </article>
                    @endif
                </div>
            </section>

            <!-- Amenities Section -->
            <section id="amenities" class="border-y border-slate-200 bg-white py-16 lg:py-20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="mx-auto max-w-2xl text-center">
                        <span class="text-xs font-semibold tracking-widest text-teal-600 uppercase">Resort Amenities</span>
                        <h2 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">Everything You Need by the Water</h2>
                        <p class="mt-3 text-sm text-slate-600 sm:text-base">
                            Relax without packing extra gear. All cottage bookings include resort grounds access and essential coastal comforts.
                        </p>
                    </div>

                    <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="rounded-2xl border border-slate-200/80 bg-slate-50 p-6">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-100 text-sky-700">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 16c1.5 1.2 3 1.2 4.5 0s3-1.2 4.5 0 3 1.2 4.5 0 3-1.2 4.5 0" />
                                    <path d="M12 4v6" />
                                    <path d="M8 10h8" />
                                </svg>
                            </div>
                            <h3 class="mt-4 text-base font-semibold text-slate-900">Clean Private Shore</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">Groomed white-sand beachfront with calm swimming zones and lifeguards on daytime duty.</p>
                        </div>

                        <div class="rounded-2xl border border-slate-200/80 bg-slate-50 p-6">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 12h16" />
                                    <path d="M6 12a6 6 0 0 0 12 0" />
                                    <path d="M9 18l-2 3" />
                                    <path d="M15 18l2 3" />
                                </svg>
                            </div>
                            <h3 class="mt-4 text-base font-semibold text-slate-900">Grill &amp; Dining Nooks</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">Dedicated barbecue stations and freshwater rinse sinks near every cottage cluster.</p>
                        </div>

                        <div class="rounded-2xl border border-slate-200/80 bg-slate-50 p-6">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-100 text-teal-700">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 8v4l2.5 2.5" />
                                </svg>
                            </div>
                            <h3 class="mt-4 text-base font-semibold text-slate-900">Kayaks &amp; Snorkeling</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">Explore nearby coral coves with paddleboards, clear kayaks, and snorkel sets at the beach desk.</p>
                        </div>

                        <div class="rounded-2xl border border-slate-200/80 bg-slate-50 p-6">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 3l7 4v5c0 5-3.5 8.5-7 9-3.5-.5-7-4-7-9V7l7-4z" />
                                    <path d="M9 12l2 2 4-4" />
                                </svg>
                            </div>
                            <h3 class="mt-4 text-base font-semibold text-slate-900">24/7 Gated Parking</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">Complimentary gated parking, round-the-clock resort security, and warm shower facilities.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- How It Works (User & Admin Booking Workflow) -->
            <section id="how-it-works" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
                <div class="grid gap-12 lg:grid-cols-12 lg:items-center">
                    <div class="lg:col-span-6">
                        <span class="text-xs font-semibold tracking-widest text-sky-600 uppercase">Simple 2-Role Booking Flow</span>
                        <h2 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">From Date Search to Check-In in 3 Steps</h2>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                            Our reservation system keeps cottage scheduling conflict-free for guests while giving resort admins full visibility over arrivals and availability.
                        </p>

                        <ol class="mt-8 space-y-6">
                            <li class="flex gap-4">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-sky-600 text-sm font-semibold text-white">1</span>
                                <div>
                                    <h3 class="text-base font-semibold text-slate-900">Choose Your Cottage &amp; Stay Type</h3>
                                    <p class="mt-1 text-sm text-slate-600">Pick Day Use or Overnight dates, check guest capacity, and preview transparent rates upfront.</p>
                                </div>
                            </li>
                            <li class="flex gap-4">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-sky-600 text-sm font-semibold text-white">2</span>
                                <div>
                                    <h3 class="text-base font-semibold text-slate-900">Submit Reservation as a Guest</h3>
                                    <p class="mt-1 text-sm text-slate-600">Receive a unique booking code (e.g., <code class="rounded bg-slate-200/70 px-1.5 py-0.5 text-xs">DSR-2026-0001</code>) and track approval status from your dashboard.</p>
                                </div>
                            </li>
                            <li class="flex gap-4">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-sky-600 text-sm font-semibold text-white">3</span>
                                <div>
                                    <h3 class="text-base font-semibold text-slate-900">Admin Confirmation &amp; Smooth Arrival</h3>
                                    <p class="mt-1 text-sm text-slate-600">Resort admins verify payment, confirm the cottage slot, and check you in effortlessly at the gate.</p>
                                </div>
                            </li>
                        </ol>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2 lg:col-span-6">
                        <div class="rounded-2xl border border-sky-200 bg-white p-6 shadow-sm">
                            <span class="inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-800">Guest (User) Portal</span>
                            <h3 class="mt-4 text-lg font-semibold text-slate-900">For Resort Guests</h3>
                            <ul class="mt-4 space-y-2.5 text-sm text-slate-600">
                                <li class="flex items-center gap-2">
                                    <span class="h-1.5 w-1.5 rounded-full bg-sky-600"></span>
                                    Live cottage date availability
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="h-1.5 w-1.5 rounded-full bg-sky-600"></span>
                                    Day-use &amp; overnight price preview
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="h-1.5 w-1.5 rounded-full bg-sky-600"></span>
                                    Booking receipts &amp; status tracking
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="h-1.5 w-1.5 rounded-full bg-sky-600"></span>
                                    Self-service pre-arrival cancellation
                                </li>
                            </ul>
                        </div>

                        <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 text-white shadow-sm">
                            <span class="inline-flex rounded-full bg-teal-500/20 px-3 py-1 text-xs font-semibold text-teal-300">Admin Console</span>
                            <h3 class="mt-4 text-lg font-semibold">For Resort Staff</h3>
                            <ul class="mt-4 space-y-2.5 text-sm text-slate-300">
                                <li class="flex items-center gap-2">
                                    <span class="h-1.5 w-1.5 rounded-full bg-teal-400"></span>
                                    Cottage inventory &amp; rate management
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="h-1.5 w-1.5 rounded-full bg-teal-400"></span>
                                    Booking approval &amp; payment logs
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="h-1.5 w-1.5 rounded-full bg-teal-400"></span>
                                    Maintenance &amp; holiday date blocking
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="h-1.5 w-1.5 rounded-full bg-teal-400"></span>
                                    Daily arrival &amp; occupancy overview
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Guest Reviews -->
            <section id="reviews" class="border-t border-slate-200 bg-slate-100/70 py-16 lg:py-20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
                        <div>
                            <span class="text-xs font-semibold tracking-widest text-sky-600 uppercase">Verified Stays</span>
                            <h2 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">Loved by Families &amp; Weekend Travelers</h2>
                        </div>
                        <p class="text-sm font-medium text-slate-600">4.9 average rating across cottage stays</p>
                    </div>

                    <div class="mt-10 grid gap-6 md:grid-cols-3">
                        <blockquote class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <p class="text-sm font-semibold text-amber-500">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">
                                &ldquo;Booking the Coral Cove Cottage for our family day trip was effortless. The beachfront deck was spotless and right next to the calm swimming area.&rdquo;
                            </p>
                            <footer class="mt-4 border-t border-slate-100 pt-3 text-xs font-semibold text-slate-900">
                                Alyssa M. &bull; <span class="font-normal text-slate-500">Coral Cove Cottage</span>
                            </footer>
                        </blockquote>

                        <blockquote class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <p class="text-sm font-semibold text-amber-500">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">
                                &ldquo;We stayed overnight at Palm Horizon Villa with eight relatives. Cold A/C, clean private bath, and fast confirmation from the resort desk.&rdquo;
                            </p>
                            <footer class="mt-4 border-t border-slate-100 pt-3 text-xs font-semibold text-slate-900">
                                Marco D. &bull; <span class="font-normal text-slate-500">Palm Horizon Villa</span>
                            </footer>
                        </blockquote>

                        <blockquote class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <p class="text-sm font-semibold text-amber-500">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">
                                &ldquo;Sunset Driftwood Cabana gave us the quietest golden hour view. Loved being able to compare day-use and overnight rates right away.&rdquo;
                            </p>
                            <footer class="mt-4 border-t border-slate-100 pt-3 text-xs font-semibold text-slate-900">
                                Camille R. &bull; <span class="font-normal text-slate-500">Sunset Driftwood Cabana</span>
                            </footer>
                        </blockquote>
                    </div>
                </div>
            </section>

            <!-- Final Call to Action -->
            <section class="bg-gradient-to-r from-sky-700 to-teal-700 py-14 text-white">
                <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 sm:px-6 md:flex-row md:items-center lg:px-8">
                    <div>
                        <h2 class="text-2xl font-semibold tracking-tight sm:text-3xl">Ready for Sun, Sand, and Sea?</h2>
                        <p class="mt-1.5 text-sm text-sky-100 sm:text-base">
                            Lock in your preferred beachfront cottage before weekend slots fill up.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="#cottages" class="rounded-xl bg-amber-400 px-6 py-3 text-sm font-semibold text-slate-950 shadow-sm transition hover:bg-amber-300">
                            Browse Cottages
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-xl border border-white/30 bg-white/10 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
                                Create Guest Account
                            </a>
                        @endif
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="bg-slate-950 py-12 text-slate-400">
            <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:px-8">
                <div>
                    <p class="text-base font-semibold text-white">DSR Beach Resort</p>
                    <p class="mt-2 text-xs leading-relaxed">
                        Private coastal cottages for family getaways, day trips, and serene overnight stays by the water.
                    </p>
                </div>
                <div>
                    <p class="text-xs font-semibold tracking-wider text-slate-200 uppercase">Resort Hours</p>
                    <ul class="mt-3 space-y-1.5 text-xs">
                        <li>Day Use: 8:00 AM – 5:00 PM</li>
                        <li>Overnight Check-in: 2:00 PM</li>
                        <li>Overnight Check-out: 12:00 PM</li>
                    </ul>
                </div>
                <div>
                    <p class="text-xs font-semibold tracking-wider text-slate-200 uppercase">Quick Links</p>
                    <ul class="mt-3 space-y-1.5 text-xs">
                        <li><a href="#cottages" class="hover:text-white">Cottages &amp; Rates</a></li>
                        <li><a href="#amenities" class="hover:text-white">Amenities</a></li>
                        <li><a href="#how-it-works" class="hover:text-white">Booking Guide</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-xs font-semibold tracking-wider text-slate-200 uppercase">Reservations Desk</p>
                    <ul class="mt-3 space-y-1.5 text-xs">
                        <li>Coastal Highway, Cove Bay</li>
                        <li>reservations@dsrbeachresort.test</li>
                        <li>Daily Support: 7:00 AM – 9:00 PM</li>
                    </ul>
                </div>
            </div>
            <div class="mx-auto mt-10 max-w-7xl border-t border-slate-800 px-4 pt-6 text-center text-xs text-slate-500 sm:px-6 lg:px-8">
                &copy; {{ date('Y') }} DSR Beach Resort. All rights reserved.
            </div>
        </footer>

        <!-- Booking Preview Modal -->
        <div id="booking-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs" role="dialog" aria-modal="true" aria-labelledby="modal-title">
            <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="text-xs font-semibold tracking-wider text-sky-600 uppercase">Reservation Preview</span>
                        <h3 id="modal-title" class="mt-1 text-xl font-semibold text-slate-900">Cottage Name</h3>
                    </div>
                    <button id="modal-close" type="button" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Close modal">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                        </svg>
                    </button>
                </div>

                <div class="mt-5 space-y-4">
                    <div>
                        <label for="modal-stay-type" class="block text-xs font-semibold text-slate-600 uppercase">Stay Type</label>
                        <select id="modal-stay-type" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800">
                            <option value="day_use">Day Use (8:00 AM – 5:00 PM)</option>
                            <option value="overnight">Overnight (2:00 PM – 12:00 PM)</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="modal-date" class="block text-xs font-semibold text-slate-600 uppercase">Check-in Date</label>
                            <input id="modal-date" type="date" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800" />
                        </div>
                        <div>
                            <label for="modal-nights" class="block text-xs font-semibold text-slate-600 uppercase">Nights / Slots</label>
                            <input id="modal-nights" type="number" min="1" max="14" value="1" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800" />
                        </div>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4 text-sm">
                        <div class="flex justify-between text-slate-600">
                            <span>Max Capacity</span>
                            <span id="modal-capacity" class="font-medium text-slate-900">—</span>
                        </div>
                        <div class="mt-2 flex justify-between border-t border-slate-200 pt-2 text-base font-semibold text-slate-900">
                            <span>Estimated Total</span>
                            <span id="modal-total" class="text-sky-700">&#8369;0</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap items-center justify-end gap-3">
                    <button id="modal-cancel" type="button" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Close
                    </button>
                    @auth
                        <a id="modal-book-link" href="{{ route('bookings.create') }}" class="rounded-xl bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-700">
                            Continue to Booking
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-xl border border-sky-200 bg-sky-50 px-4 py-2.5 text-sm font-semibold text-sky-700 hover:bg-sky-100">
                            Log in
                        </a>
                        <a href="{{ route('register') }}" class="rounded-xl bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-700">
                            Create Account to Book
                        </a>
                    @endauth
                </div>
                @guest
                    <p class="mt-3 text-xs text-slate-500">
                        You need to create a guest account (or log in) before submitting a cottage reservation.
                    </p>
                @endguest
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
                const mobileMenu = document.getElementById('mobile-menu');
                const menuOpenIcon = mobileMenuToggle?.querySelector('[data-menu-open-icon]');
                const menuCloseIcon = mobileMenuToggle?.querySelector('[data-menu-close-icon]');

                function setMobileMenuOpen(isOpen) {
                    mobileMenu?.classList.toggle('hidden', !isOpen);
                    mobileMenuToggle?.setAttribute('aria-expanded', String(isOpen));
                    mobileMenuToggle?.setAttribute('aria-label', isOpen ? 'Close navigation menu' : 'Open navigation menu');
                    menuOpenIcon?.classList.toggle('hidden', isOpen);
                    menuCloseIcon?.classList.toggle('hidden', !isOpen);
                }

                mobileMenuToggle?.addEventListener('click', () => {
                    const isOpen = mobileMenuToggle.getAttribute('aria-expanded') === 'true';
                    setMobileMenuOpen(!isOpen);
                });
                mobileMenu?.querySelectorAll('a').forEach((link) => {
                    link.addEventListener('click', () => setMobileMenuOpen(false));
                });
                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') setMobileMenuOpen(false);
                });

                const today = new Date().toISOString().split('T')[0];
                const searchDate = document.getElementById('search-check-in');
                const modalDate = document.getElementById('modal-date');
                if (searchDate) {
                    searchDate.min = today;
                    searchDate.value = today;
                }
                if (modalDate) {
                    modalDate.min = today;
                    modalDate.value = today;
                }

                const filterButtons = document.querySelectorAll('.filter-btn');
                const cottageCards = document.querySelectorAll('.cottage-card');

                function applyFilters(category, minCapacity = 1) {
                    let visibleCount = 0;
                    cottageCards.forEach((card) => {
                        const cardCategory = card.dataset.category;
                        const cardCapacity = Number(card.dataset.capacity || 0);
                        const matchesCategory = category === 'all' || cardCategory === category;
                        const matchesCapacity = cardCapacity >= minCapacity;
                        const show = matchesCategory && matchesCapacity;
                        card.classList.toggle('hidden', !show);
                        if (show) visibleCount += 1;
                    });
                    return visibleCount;
                }

                function setActiveFilterButton(selected) {
                    filterButtons.forEach((btn) => {
                        const isActive = btn.dataset.filter === selected;
                        btn.classList.toggle('bg-slate-900', isActive);
                        btn.classList.toggle('text-white', isActive);
                        btn.classList.toggle('border', !isActive);
                        btn.classList.toggle('border-slate-300', !isActive);
                        btn.classList.toggle('bg-white', !isActive);
                        btn.classList.toggle('text-slate-700', !isActive);
                    });
                }

                filterButtons.forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const filter = btn.dataset.filter;
                        setActiveFilterButton(filter);
                        applyFilters(filter, 1);
                    });
                });

                const availabilityForm = document.getElementById('availability-form');
                const availabilityFeedback = document.getElementById('availability-feedback');
                availabilityForm?.addEventListener('submit', (e) => {
                    e.preventDefault();
                    const category = document.getElementById('search-category').value;
                    const guests = Number(document.getElementById('search-guests').value || 1);
                    const stayType = document.getElementById('search-stay-type').value === 'overnight' ? 'Overnight' : 'Day Use';
                    const date = searchDate?.value || today;

                    setActiveFilterButton(category);
                    const count = applyFilters(category, guests);

                    availabilityFeedback.textContent = count > 0
                        ? `Showing ${count} available cottage${count > 1 ? 's' : ''} for ${stayType} on ${date} (${guests}+ guest capacity).`
                        : `No single cottage matches ${guests}+ guests in that style — try selecting All Cottages or Pavilion.`;
                    availabilityFeedback.classList.remove('hidden');
                    document.getElementById('cottages')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });

                const modal = document.getElementById('booking-modal');
                const modalTitle = document.getElementById('modal-title');
                const modalCapacity = document.getElementById('modal-capacity');
                const modalStayType = document.getElementById('modal-stay-type');
                const modalNights = document.getElementById('modal-nights');
                const modalTotal = document.getElementById('modal-total');
                const modalBookLink = document.getElementById('modal-book-link');
                const bookingBaseUrl = @json(route('bookings.create'));
                let activeRates = { day: 0, night: 0, slug: '' };

                function updateModalEstimate() {
                    const stay = modalStayType.value;
                    const units = stay === 'day_use' ? 1 : Math.max(1, Number(modalNights.value || 1));
                    modalNights.disabled = stay === 'day_use';
                    if (stay === 'day_use') modalNights.value = '1';
                    const total = (stay === 'day_use' ? activeRates.day : activeRates.night) * units;
                    modalTotal.textContent = `\u20B1${total.toLocaleString('en-PH')}`;

                    if (modalBookLink && activeRates.slug) {
                        const params = new URLSearchParams({
                            cottage: activeRates.slug,
                            stay_type: stay,
                            check_in_date: modalDate.value || today,
                        });
                        modalBookLink.href = `${bookingBaseUrl}?${params.toString()}`;
                    }
                }

                document.querySelectorAll('.reserve-btn').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        activeRates = {
                            day: Number(btn.dataset.dayRate || 0),
                            night: Number(btn.dataset.nightRate || 0),
                            slug: btn.dataset.slug || '',
                        };
                        modalTitle.textContent = btn.dataset.cottage;
                        modalCapacity.textContent = `Up to ${btn.dataset.capacity} guests`;
                        modalStayType.value = document.getElementById('search-stay-type')?.value || 'day_use';
                        if (searchDate?.value) modalDate.value = searchDate.value;
                        updateModalEstimate();
                        modal.classList.remove('hidden');
                        modal.classList.add('flex');
                    });
                });

                function closeModal() {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }

                modalStayType?.addEventListener('change', updateModalEstimate);
                modalNights?.addEventListener('input', updateModalEstimate);
                modalDate?.addEventListener('change', updateModalEstimate);
                document.getElementById('modal-close')?.addEventListener('click', closeModal);
                document.getElementById('modal-cancel')?.addEventListener('click', closeModal);
                modal?.addEventListener('click', (e) => {
                    if (e.target === modal) closeModal();
                });
            });
        </script>
    </body>
</html>
