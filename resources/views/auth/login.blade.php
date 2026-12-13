<x-app-layout title="Log In">
    <div class="mx-auto max-w-md py-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="text-center">
                <span class="inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-800">
                    Guest &amp; Admin Sign In
                </span>
                <h1 class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">Sign in to Your Account</h1>
                <p class="mt-1.5 text-sm text-slate-600">
                    Enter your email and password to continue.
                </p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold tracking-wide text-slate-700 uppercase">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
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
                        autocomplete="current-password"
                        placeholder="Enter your password"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none"
                    >
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                    <span>Remember me</span>
                </label>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-sky-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700"
                >
                    Log In
                </button>
            </form>

            <div class="my-5 flex items-center gap-3 text-xs text-slate-400" aria-hidden="true">
                <span class="h-px flex-1 bg-slate-200"></span>
                <span>OR</span>
                <span class="h-px flex-1 bg-slate-200"></span>
            </div>

            <a href="{{ route('auth.google.redirect') }}" class="inline-flex w-full items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2">
                Continue with Google
            </a>

            <div class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-600">
                Need an account before booking a cottage?
                <a href="{{ route('register') }}" class="font-semibold text-sky-600 hover:text-sky-700">
                    Create an account
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
