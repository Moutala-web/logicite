<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campagne;
use Illuminate\Http\Request;

class CampagneController extends Controller
{
    // Affiche la liste des campagnes
    public function index()
    {
        $campagnes = Campagne::orderBy('created_at', 'desc')->get();
        return view('admin.campagnes.index', compact('campagnes'));
    }

    // Affiche le formulaire de création
    public function create()
    {
        return view('admin.campagnes.create');
    }

    // Enregistre la nouvelle campagne
    // On valide les données puis on crée la campagne
    public function store(Request $request)
    {
        $request->validate([
            'annee_universitaire' => ['required', 'string', 'max:20'],
            'date_debut'          => ['required', 'date'],
            'date_fin'            => ['required', 'date', 'after:date_debut'],
            'description'         => ['nullable', 'string'],
        ]);

        Campagne::create([
            'annee_universitaire' => $request->annee_universitaire,
            'date_debut'          => $request->date_debut,
            'date_fin'            => $request->date_fin,
            'description'         => $request->description,
            'statut'              => 'fermee',
        ]);

        return redirect()->route('admin.campagnes.index')
               ->with('success', 'Campagne créée avec succès !');
    }

    // Ouvre la campagne → les étudiants peuvent faire des demandes
    // On ferme d'abord toutes les autres campagnes ouvertes
    public function ouvrir(Campagne $campagne)
    {
        // Fermer toutes les campagnes ouvertes
        Campagne::where('statut', 'ouverte')->update(['statut' => 'fermee']);

        // Ouvrir la campagne sélectionnée
        $campagne->update(['statut' => 'ouverte']);

        return redirect()->route('admin.campagnes.index')
               ->with('success', 'Campagne ouverte avec succès !');
    }

    // Ferme la campagne → plus aucune demande possible
    public function fermer(Campagne $campagne)
    {
        $campagne->update(['statut' => 'fermee']);

        return redirect()->route('admin.campagnes.index')
               ->with('success', 'Campagne fermée avec succès !');
    }

    // Publie les résultats → les étudiants peuvent voir leurs résultats
    public function publierResultats(Campagne $campagne)
    {
        $campagne->update(['statut' => 'resultats_publies']);

        return redirect()->route('admin.campagnes.index')
               ->with('success', 'Résultats publiés avec succès !');
    }
}