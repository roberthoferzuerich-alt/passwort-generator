<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('vault.index');
        }

        $userNames = User::orderBy('name')->pluck('name')->all();

        return view('auth.login', [
            'userNames' => $userNames,
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Bitte gib deinen Namen oder deine E-Mail ein.',
            'password.required' => 'Bitte gib dein Passwort ein.',
        ]);

        $loginValue = trim($validated['login']);

        // Erlaubt bequemes Einloggen per Vorname (z. B. "Annemarie" / "Robert") ODER E-Mail
        $user = User::whereRaw('LOWER(email) = ?', [mb_strtolower($loginValue, 'UTF-8')])
            ->orWhereRaw('LOWER(name) = ?', [mb_strtolower($loginValue, 'UTF-8')])
            ->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return back()
                ->withInput($request->only('login'))
                ->withErrors(['login' => 'Name oder Passwort stimmt leider nicht. Bitte nochmal prüfen.']);
        }

        Auth::login($user, (bool) $request->boolean('remember', true));
        $request->session()->regenerate();

        return redirect()->intended(route('vault.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', '👋 Sicher abgemeldet.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Bitte dein aktuelles Passwort eingeben.',
            'new_password.min' => 'Das neue Passwort sollte mindestens 8 Zeichen lang sein.',
            'new_password.confirmed' => 'Die Wiederholung des neuen Passworts stimmt nicht überein.',
        ]);

        /** @var User $user */
        $user = $request->user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Dein aktuelles Passwort war nicht richtig.']);
        }

        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return back()->with('status', '✅ Dein Anmelde-Passwort wurde sicher geändert.');
    }
}
