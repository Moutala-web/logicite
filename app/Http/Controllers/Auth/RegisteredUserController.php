<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        // Validation des champs
        $request->validate([
            'ine'      => ['required', 'string', 'max:20'],
            'email'    => ['required', 'string', 'email', 'max:100'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Vérification dans etudiants_autorises
        $etudiant = DB::table('etudiants_autorises')
            ->where('ine', $request->ine)
            ->where('email', $request->email)
            ->first();

        // INE et email ne correspondent pas
        if (!$etudiant) {
            return back()->withErrors([
                'ine' => 'Votre INE ou email ne correspond à aucun étudiant enregistré.',
            ])->withInput();
        }

        // Vérifier si le compte existe déjà
        if ($etudiant->est_inscrit) {
            return back()->withErrors([
                'ine' => 'Un compte existe déjà avec cet INE.',
            ])->withInput();
        }

        // Créer le compte étudiant
        $user = User::create([
            'ine'       => $etudiant->ine,
            'nom'       => $etudiant->nom,
            'prenom'    => $etudiant->prenom,
            'email'     => $etudiant->email,
            'password'  => Hash::make($request->password),
            'role'      => 'etudiant',
            'is_active' => true,
        ]);

        // Marquer l'étudiant comme inscrit
        DB::table('etudiants_autorises')
            ->where('ine', $request->ine)
            ->update(['est_inscrit' => true]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('login'))->with('success', 'Compte créé avec succès ! Connectez-vous.');
    }
}