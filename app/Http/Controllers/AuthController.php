<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Handles one-step registration, sign-in, and sign-out via the shared auth modal.
 *
 * Registration requires only a unique nickname (`name`) and password—no email
 * address—to remove onboarding barriers for older adults. Defaults "remember me"
 * to true across browser restarts and regenerates sessions on entry.
 */
class AuthController extends Controller
{
    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::query()->create([
            'name' => $request->string('name')->trim()->toString(),
            'password' => $request->string('password')->toString(),
            'role' => UserRole::User,
        ]);

        Auth::login($user, remember: $request->boolean('remember', true));
        $request->session()->regenerate();

        return back()->with('status', "Herzlich willkommen im PlauderStübchen, {$user->name}! Dein Platz ist eingerichtet.");
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $inputName = $request->string('name')->trim()->toString();
        $throttleKey = Str::lower($inputName).'|'.($request->ip() ?? 'unknown');

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withErrors([
                    'name' => "🛡️ Kleine Sicherheitspause ({$seconds} Sekunden): Das Passwort hat fünfmal nicht gestimmt. Zum Schutz deines Kontos warte bitte kurz, bevor du es noch einmal in Ruhe probierst.",
                ], 'login')
                ->withInput($request->only('name'));
        }

        $matchedUser = User::query()
            ->whereRaw('LOWER(name) = ?', [Str::lower($inputName)])
            ->first();

        $credentials = [
            'name' => $matchedUser?->name ?? $inputName,
            'password' => $request->string('password')->toString(),
        ];

        if (! Auth::attempt($credentials, remember: $request->boolean('remember', true))) {
            RateLimiter::hit($throttleKey, 60);

            // Route credential errors into the `login` bag so the modal reopens on the login tab
            // without colliding with registration field errors.
            return back()
                ->withErrors(['name' => 'Dieser Rufname oder das Passwort stimmt leider nicht.'], 'login')
                ->withInput($request->only('name'));
        }

        RateLimiter::clear($throttleKey);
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
