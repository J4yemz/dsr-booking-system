<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the account creation view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming guest account registration request.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = User::query()->create([
            'name' => $request->string('name')->trim()->toString(),
            'username' => $request->string('username')->trim()->lower()->toString(),
            'email' => $request->string('email')->trim()->lower()->toString(),
            'role' => UserRole::User,
            'password' => $request->string('password')->toString(),
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('status', 'Account created! You can now reserve a cottage.');
    }
}
