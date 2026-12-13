<x-app-layout title="Profile">
    <div class="mx-auto max-w-2xl">
        <div class="mb-6">
            <span class="text-xs font-semibold tracking-wider text-sky-600 uppercase">Account Settings</span>
            <h1 class="mt-1 text-2xl font-semibold text-slate-900">Your Profile</h1>
            <p class="mt-1 text-sm text-slate-600">Manage your account details and password.</p>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-semibold text-slate-900">Account details</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Name</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $user->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Email</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $user->email ?: 'Not provided' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Username</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $user->username ?: 'Not set' }}</dd>
                </div>
            </dl>

            @if ($user->google_id !== null && $user->username === null)
                <form method="POST" action="{{ route('profile.username.update') }}" class="mt-6 border-t border-slate-100 pt-5">
                    @csrf
                    @method('PUT')

                    <h3 class="text-sm font-semibold text-slate-900">Set your username</h3>
                    <p class="mt-1 text-sm text-slate-600">Choose a unique username to use with your account.</p>

                    <div class="mt-4">
                        <label for="username" class="block text-xs font-semibold tracking-wide text-slate-700 uppercase">Username</label>
                        <input
                            id="username"
                            name="username"
                            type="text"
                            value="{{ old('username') }}"
                            required
                            minlength="3"
                            maxlength="50"
                            autocomplete="username"
                            placeholder="letters, numbers, dashes or underscores"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none"
                        >
                        @error('username')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="mt-4 rounded-xl bg-sky-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700"
                    >
                        Save Username
                    </button>
                </form>
            @endif
        </section>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-semibold text-slate-900">Password</h2>
            @if ($user->google_id !== null)
                <p class="mt-1 text-sm text-slate-600">
                    You can set or update a password here while continuing to use Google sign-in.
                </p>
            @else
                <p class="mt-1 text-sm text-slate-600">
                    Enter your current password to choose a new one.
                </p>
            @endif

            <form method="POST" action="{{ route('profile.password.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                @if ($requiresCurrentPassword)
                    <div>
                        <label for="current_password" class="block text-xs font-semibold tracking-wide text-slate-700 uppercase">Current Password</label>
                        <input
                            id="current_password"
                            name="current_password"
                            type="password"
                            required
                            autocomplete="current-password"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none"
                        >
                        @error('current_password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <div>
                    <label for="password" class="block text-xs font-semibold tracking-wide text-slate-700 uppercase">New Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="Minimum 8 characters"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none"
                    >
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold tracking-wide text-slate-700 uppercase">Confirm New Password</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-sky-500 focus:bg-white focus:outline-none"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-sky-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700 sm:w-auto"
                >
                    Update Password
                </button>
            </form>
        </section>
    </div>
</x-app-layout>
