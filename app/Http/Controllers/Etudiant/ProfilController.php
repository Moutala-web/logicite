<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    // Affiche la page profil de l'étudiant connecté
    public function index()
    {
        $user = auth()->user();
        return view('etudiant.profil.index', compact('user'));
    }

    // Met à jour le téléphone et la photo de profil
    // On vérifie si une photo a été uploadée avant de la traiter
    public function update(Request $request)
    {
        $request->validate([
            'telephone' => ['nullable', 'string', 'max:20'],
            'photo'     => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ]);

        $user = auth()->user();
        $data = ['telephone' => $request->telephone];

        // Si une nouvelle photo est uploadée
        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($user->photo && Storage::disk('public')->exists('photos/' . $user->photo)) {
                Storage::disk('public')->delete('photos/' . $user->photo);
            }

            // Stocker la nouvelle photo dans storage/app/public/photos
            $nomFichier = 'photo_' . $user->id . '_' . time() . '.' . $request->file('photo')->extension();
            $request->file('photo')->storeAs('photos', $nomFichier, 'public');
            $data['photo'] = $nomFichier;
        }

        $user->update($data);

        return redirect()->route('etudiant.profil.index')
               ->with('success', 'Profil mis à jour avec succès !');
    }

    // Met à jour le mot de passe de l'étudiant
    // On vérifie d'abord que l'ancien mot de passe est correct
    public function updatePassword(Request $request)
    {
        $request->validate([
            'ancien_password'  => ['required', 'string'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = auth()->user();

        // Vérifier que l'ancien mot de passe est correct
        if (!Hash::check($request->ancien_password, $user->password)) {
            return back()->withErrors([
                'ancien_password' => 'L\'ancien mot de passe est incorrect.'
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('etudiant.profil.index')
               ->with('success', 'Mot de passe modifié avec succès !');
    }
}