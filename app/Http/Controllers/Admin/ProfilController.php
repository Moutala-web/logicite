<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    // Affiche la page profil de l'admin connecté
    public function index()
    {
        $user = auth()->user();
        return view('admin.profil.index', compact('user'));
    }

    // Met à jour la photo de profil de l'admin
    public function update(Request $request)
    {
        $request->validate([
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ]);

        $user = auth()->user();
        $data = [];

        // Si une nouvelle photo est uploadée
        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($user->photo && Storage::disk('public')->exists('photos/' . $user->photo)) {
                Storage::disk('public')->delete('photos/' . $user->photo);
            }

            // Stocker la nouvelle photo
            $nomFichier = 'photo_' . $user->id . '_' . time() . '.' . $request->file('photo')->extension();
            $request->file('photo')->storeAs('photos', $nomFichier, 'public');
            $data['photo'] = $nomFichier;
        }

        if (!empty($data)) {
            $user->update($data);
        }

        return redirect()->route('admin.profil.index')
               ->with('success', 'Photo de profil mise à jour avec succès !');
    }

    // Met à jour le mot de passe de l'admin
    public function updatePassword(Request $request)
    {
        $request->validate([
            'ancien_password' => ['required', 'string'],
            'password'        => ['required', 'string', 'min:8', 'confirmed'],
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

        return redirect()->route('admin.profil.index')
               ->with('success', 'Mot de passe modifié avec succès !');
    }
}