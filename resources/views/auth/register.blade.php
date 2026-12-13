<x-app-layout title="Create Account">
    <div class="mx-auto max-w-md py-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="text-center">
                <span class="inline-flex rounded-full bg-teal-100 px-3 py-1 text-xs font-semibold text-teal-800">
                    Required Before Booking
                </span>
                <h1 class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">Create Your Guest Account</h1>
                <p class="mt-1.5 text-sm text-slate-600">
                    Register a username and password to reserve cottages and manage your bookings.
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-semibold tracking-wide text-slate-700 uppercase">Full Name</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Juan Dela Cruz"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none"
                    >
                </div>

                <div>
                    <label for="username" class="block text-xs font-semibold tracking-wide text-slate-700 uppercase">Username</label>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        value="{{ old('username') }}"
                        required
                        autocomplete="username"
                        placeholder="letters, numbers, dashes or underscores"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none"
                    >
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold tracking-wide text-slate-700 uppercase">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="you@example.com"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold tracking-wide text-slate-700 uppercase">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="Minimum 8 characters"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold tracking-wide text-slate-700 uppercase">Confirm Password</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="Re-enter your password"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none"
                    >
                </div>

                <button
                    type="submit"
                    class="mt-2 w-full rounded-xl bg-sky-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700"
                >
                    Create Account
                </button>
            </form>

            <div class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-600">
                Already have an account?
                <a href="{{ route('login') }}" class="font-semibold text-sky-600 hover:text-sky-700">
                    Log in here
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
