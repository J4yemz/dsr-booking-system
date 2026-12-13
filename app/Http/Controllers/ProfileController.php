<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\UpdatePasswordRequest;
use App\Http\Requests\Auth\UpdateUsernameRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('profile.edit', [
            'user' => $user,
            'requiresCurrentPassword' => $user->password !== null && $user->google_id === null,
        ]);
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $request->user()->update([
            'password' => $request->string('password')->toString(),
        ]);

        return redirect()->route('profile.edit')->with('status', 'Your password has been updated.');
    }

    public function updateUsername(UpdateUsernameRequest $request): RedirectResponse
    {
        $request->user()->update([
            'username' => $request->string('username')->trim()->lower()->toString(),
        ]);

        return redirect()->route('profile.edit')->with('status', 'Your username has been set.');
    }
}
