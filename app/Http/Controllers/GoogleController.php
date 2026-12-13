<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Exception $exception) {
            Log::error('Google OAuth callback failed.', ['exception' => $exception]);

            return redirect('/login')->withErrors('Google login failed. Please try again.');
        }

        $email = strtolower(trim((string) $googleUser->getEmail()));

        if ($email === '') {
            return redirect('/login')->withErrors('Google did not provide an email address. Please try again.');
        }

        // Find by Google identity or email to avoid creating a duplicate account.
        $user = User::query()->where('google_id', $googleUser->getId())
            ->orWhere('email', $email)
            ->first();

        if ($user) {
            $user->google_id = $googleUser->getId();
            $user->save();
        } else {
            $user = new User([
                'name' => $googleUser->getName(),
                'email' => $email,
                'role' => UserRole::User,
                'password' => Str::random(32),
            ]);
            $user->google_id = $googleUser->getId();
            $user->email_verified_at = now();
            $user->save();
        }

        Auth::login($user, remember: true);

        return redirect()->intended('/dashboard');
    }
}
