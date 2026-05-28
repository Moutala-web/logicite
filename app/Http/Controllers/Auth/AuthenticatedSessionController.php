<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    // Affiche la page de connexion
    public function create(): View
    {
        return view('auth.login');
    }

    // Traite la connexion
    public function store(LoginRequest $request): RedirectResponse
    {
        // Clé unique pour identifier les tentatives par IP et email
        $key = Str::lower($request->email) . '|' . $request->ip();

        // Vérifier si l'utilisateur a dépassé 5 tentatives
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'email' => "Trop de tentatives. Réessayez dans {$seconds} secondes."
            ]);
        }

        // Tenter la connexion
        if (!Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            // Incrémenter le compteur de tentatives (expire après 5 minutes)
            RateLimiter::hit($key, 300);

            return back()->withErrors([
                'email' => 'Ces identifiants ne correspondent à aucun compte.'
            ]);
        }

        // Connexion réussie → réinitialiser le compteur
        RateLimiter::clear($key);
        $request->session()->regenerate();

        $user = auth()->user();

        // Redirection selon le rôle
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('etudiant.dashboard');
    }

    // Déconnexion
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}