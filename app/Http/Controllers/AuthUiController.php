<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthUiController extends Controller
{
    public function loginView(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'national_id' => 'required|string|max:13',
        ]);

        $user = User::query()->firstOrCreate(
            ['national_id' => $request->national_id],
            [
                'name' => fake()->name(),
                'phone' => fake()->phoneNumber(),
                'email' => fake()->email(),
                'address' => fake()->address(),
            ],
        );

        Auth::login($user);

        $request->session()->regenerate(); // prevent session fixation

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', __('ui.logged_out'));
    }
}
