<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\Campagne;
use App\Models\Demande;
use Illuminate\Http\Request;

class DemandeController extends Controller
{
    // Affiche le formulaire de demande
    public function create()
    {
        // Chercher une campagne ouverte
        $campagne = Campagne::where('statut', 'ouverte')->first();

        // Si aucune campagne ouverte → rediriger avec message
        if (!$campagne) {
            return redirect()->route('etudiant.dashboard')
                   ->with('error', 'Aucune campagne de demande n\'est ouverte pour le moment.');
        }

        // Vérifier si l'étudiant a déjà une demande pour cette campagne
        $demandeExistante = Demande::where('user_id', auth()->id())
                                   ->where('campagne_id', $campagne->id)
                                   ->first();

        if ($demandeExistante) {
            return redirect()->route('etudiant.dashboard')
                   ->with('error', 'Vous avez déjà soumis une demande pour cette campagne.');
        }

        return view('etudiant.demande.create', compact('campagne'));
    }

    // Enregistre la demande
    public function store(Request $request)
    {
        $request->validate([
            'type_chambre_souhaite' => ['required', 'in:unique,quadruple'],
            'province_origine'      => ['required', 'string', 'max:100'],
            'situation_familiale'   => ['required', 'in:orphelin,enfant_fonctionnaire,boursier,autre'],
            'filiere'               => ['required', 'string', 'max:100'],
            'niveau'                => ['required', 'in:Licence 1,Licence 2,Licence 3,Master 1,Master 2,Doctorat'],
            'annee_inscription'     => ['required', 'digits:4', 'integer', 'min:2000', 'max:' . date('Y')],
            'distance_domicile'     => ['required', 'in:moins_5km,entre_5_20km,plus_20km'],
            'observations'          => ['nullable', 'string', 'max:500'],
        ]);

        $campagne = Campagne::where('statut', 'ouverte')->first();

        if (!$campagne) {
            return redirect()->route('etudiant.dashboard')
                   ->with('error', 'Aucune campagne ouverte.');
        }

        $demandeExistante = Demande::where('user_id', auth()->id())
                                   ->where('campagne_id', $campagne->id)
                                   ->first();

        if ($demandeExistante) {
            return redirect()->route('etudiant.dashboard')
                   ->with('error', 'Vous avez déjà soumis une demande pour cette campagne.');
        }

        Demande::create([
            'user_id'               => auth()->id(),
            'campagne_id'           => $campagne->id,
            'chambre_id'            => null,
            'type_chambre_souhaite' => $request->type_chambre_souhaite,
            'province_origine'      => $request->province_origine,
            'situation_familiale'   => $request->situation_familiale,
            'filiere'               => $request->filiere,
            'niveau'                => $request->niveau,
            'annee_inscription'     => $request->annee_inscription,
            'distance_domicile'     => $request->distance_domicile,
            'observations'          => $request->observations,
            'statut'                => 'en_attente',
        ]);

        return redirect()->route('etudiant.dashboard')
               ->with('success', 'Votre demande a été soumise avec succès !');
    }
}