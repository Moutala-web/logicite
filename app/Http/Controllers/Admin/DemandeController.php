<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chambre;
use App\Models\Demande;
use App\Models\Notification;
use Illuminate\Http\Request;

class DemandeController extends Controller
{
    // Affiche la liste de toutes les demandes
    public function index()
    {
        $demandes = Demande::with(['user', 'campagne', 'chambre'])
                           ->orderBy('created_at', 'desc')
                           ->paginate(20);

        return view('admin.demandes.index', compact('demandes'));
    }

    // Affiche les détails d'une demande
    public function show(Demande $demande)
    {
        $demande->load(['user', 'campagne', 'chambre']);

        $chambresDisponibles = Chambre::where('statut', 'disponible')
                                      ->where('type', $demande->type_chambre_souhaite)
                                      ->get();

        return view('admin.demandes.show', compact('demande', 'chambresDisponibles'));
    }

    // Valide la demande et assigne une chambre
    // Envoie une notification à l'étudiant
    public function valider(Request $request, Demande $demande)
    {
        $request->validate([
            'chambre_id' => ['required', 'exists:chambres,id'],
        ]);

        $chambre = Chambre::findOrFail($request->chambre_id);

        $demande->update([
            'statut'     => 'validee',
            'chambre_id' => $chambre->id,
        ]);

        $chambre->update(['statut' => 'occupee']);

        // Envoyer une notification à l'étudiant
        Notification::create([
            'user_id' => $demande->user_id,
            'titre'   => '🎉 Demande de chambre validée',
            'message' => "Votre demande de chambre a été validée. La chambre {$chambre->numero} du bâtiment {$chambre->batiment} vous a été assignée. Vous pouvez maintenant procéder au paiement.",
            'type'    => 'success',
            'lue'     => false,
        ]);

        return redirect()->route('admin.demandes.index')
               ->with('success', 'Demande validée et chambre assignée avec succès !');
    }

    // Refuse la demande avec un motif
    // Envoie une notification à l'étudiant
    public function refuser(Request $request, Demande $demande)
    {
        $request->validate([
            'motif_refus' => ['required', 'string', 'max:500'],
        ]);

        $demande->update([
            'statut'      => 'refusee',
            'motif_refus' => $request->motif_refus,
        ]);

        // Envoyer une notification à l'étudiant
        Notification::create([
            'user_id' => $demande->user_id,
            'titre'   => '❌ Demande de chambre refusée',
            'message' => "Votre demande de chambre a été refusée pour le motif suivant : {$request->motif_refus}",
            'type'    => 'error',
            'lue'     => false,
        ]);

        return redirect()->route('admin.demandes.index')
               ->with('success', 'Demande refusée avec succès !');
    }
}