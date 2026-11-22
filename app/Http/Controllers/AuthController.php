<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Handles one-step registration, sign-in, and sign-out via the shared auth modal.
 *
 * Defaults "remember me" to true so older members are not repeatedly logged out
 * across browser restarts, and regenerates sessions on entry to prevent fixation.
 */
class AuthController extends Controller
{
    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::query()->create([
            'name' => $request->string('name')->trim()->toString(),
            'email' => $request->string('email')->trim()->lower()->toString(),
            'password' => $request->string('password')->toString(),
            'role' => UserRole::User,
        ]);

        Auth::login($user, remember: $request->boolean('remember', true));
        $request->session()->regenerate();

        return back()->with('status', "Herzlich willkommen im PlauderStübchen, {$user->name}! Dein Platz ist eingerichtet.");
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = [
            'email' => $request->string('email')->trim()->lower()->toString(),
            'password' => $request->string('password')->toString(),
        ];

        if (! Auth::attempt($credentials, remember: $request->boolean('remember', true))) {
            // Route credential errors into the `login` bag so the modal reopens on the login tab
            // without colliding with registration field errors.
            return back()
                ->withErrors(['email' => 'Diese E-Mail-Adresse oder das Geheimwort stimmt leider nicht.'], 'login')
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        $name = Auth::user()->name;

        return back()->with('status', "Schön, dass du wieder da bist, {$name}!");
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Bis zum nächsten Mal im PlauderStübchen! Komm gerne bald wieder vorbei.');
    }
}
