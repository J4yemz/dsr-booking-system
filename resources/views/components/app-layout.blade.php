@props(['title' => 'DSR Beach Resort'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }} — {{ config('app.name', 'DSR Beach Resort') }}</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
        <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur-md">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between py-3.5">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-sky-500 to-teal-600 text-white shadow-sm">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 16c1.5 1.2 3 1.2 4.5 0s3-1.2 4.5 0 3 1.2 4.5 0 3-1.2 4.5 0" />
                            <path d="M2 20c1.5 1.2 3 1.2 4.5 0s3-1.2 4.5 0 3 1.2 4.5 0 3-1.2 4.5 0" />
                            <path d="M8 12a4 4 0 0 1 8 0" />
                        </svg>
                    </span>
                    <div>
                        <span class="block text-sm font-semibold text-slate-900">DSR Beach Resort</span>
                        <span class="block text-[11px] text-slate-500">Cottage Booking System</span>
                    </div>
                </a>

                <nav class="hidden items-center gap-3 text-sm md:flex">
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-1.5 font-medium text-slate-700 hover:bg-slate-100">Admin Dashboard</a>
                            <a href="{{ route('admin.cottages.index') }}" class="hidden rounded-lg px-3 py-1.5 font-medium text-slate-700 hover:bg-slate-100 sm:inline-block">Cottages</a>
                            <a href="{{ route('admin.bookings.index') }}" class="hidden rounded-lg px-3 py-1.5 font-medium text-slate-700 hover:bg-slate-100 sm:inline-block">Bookings</a>
                            <a href="{{ route('admin.blocked-dates.index') }}" class="hidden rounded-lg px-3 py-1.5 font-medium text-slate-700 hover:bg-slate-100 sm:inline-block">Blocked Dates</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-1.5 font-medium text-slate-700 hover:bg-slate-100">My Bookings</a>
                            <a href="{{ route('bookings.create') }}" class="rounded-lg bg-sky-600 px-3.5 py-1.5 font-semibold text-white hover:bg-sky-700">Book Cottage</a>
                        @endif

                        <a href="{{ route('profile.edit') }}" class="rounded-lg px-3 py-1.5 font-medium text-slate-700 hover:bg-slate-100">Profile</a>
                        <span class="hidden items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700 md:inline-flex">
                            <span>{{ auth()->user()->name }}</span>
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold uppercase {{ auth()->user()->isAdmin() ? 'bg-teal-600 text-white' : 'bg-sky-100 text-sky-800' }}">
                                {{ auth()->user()->role->value }}
                            </span>
                        </span>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">
                                Log out
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg px-3.5 py-1.5 font-medium text-slate-700 hover:bg-slate-100">Log in</a>
                        <a href="{{ route('register') }}" class="rounded-lg bg-sky-600 px-4 py-1.5 font-semibold text-white hover:bg-sky-700">Create Account</a>
                    @endauth
                </nav>
                <button
                    type="button"
                    data-app-menu-toggle
                    class="grid h-10 w-10 place-items-center rounded-lg border border-slate-300 text-slate-700 transition hover:bg-slate-100 md:hidden"
                    aria-label="Open navigation menu"
                    aria-expanded="false"
                    aria-controls="app-mobile-menu"
                >
                    <svg data-app-menu-open-icon class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg data-app-menu-close-icon class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="m6 6 12 12M18 6 6 18" />
                    </svg>
                </button>
                </div>

                <div id="app-mobile-menu" data-app-mobile-menu class="hidden border-t border-slate-200 py-3 md:hidden">
                    <nav class="grid gap-1 text-sm font-medium text-slate-700" aria-label="Mobile navigation">
                        @auth
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-100">Admin Dashboard</a>
                                <a href="{{ route('admin.cottages.index') }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-100">Cottages</a>
                                <a href="{{ route('admin.bookings.index') }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-100">Bookings</a>
                                <a href="{{ route('admin.blocked-dates.index') }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-100">Blocked Dates</a>
                            @else
                                <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-100">My Bookings</a>
                                <a href="{{ route('bookings.create') }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-100">Book Cottage</a>
                            @endif
                            <a href="{{ route('profile.edit') }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-100">Profile</a>
                            <span class="px-3 py-2 text-xs text-slate-500">Signed in as {{ auth()->user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}" class="px-3 pt-1">
                                @csrf
                                <button type="submit" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-left text-sm font-semibold text-slate-700 hover:bg-slate-100">Log out</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-100">Log in</a>
                            <a href="{{ route('register') }}" class="rounded-lg px-3 py-2.5 font-semibold text-sky-700 hover:bg-sky-50">Create Account</a>
                        @endauth
                    </nav>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <p class="font-semibold">Please check the form:</p>
                    <ul class="mt-1 list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </body>
</html>
