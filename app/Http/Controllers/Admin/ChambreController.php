<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chambre;
use Illuminate\Http\Request;

class ChambreController extends Controller
{
    // Affiche la liste de toutes les chambres
    // On pagine par 20 pour ne pas afficher trop de lignes
    public function index()
    {
        $chambres = Chambre::orderBy('numero')->paginate(20);
        return view('admin.chambres.index', compact('chambres'));
    }

    // Affiche le formulaire de création d'une chambre
    public function create()
    {
        return view('admin.chambres.create');
    }

    // Reçoit les données du formulaire, les valide
    // et enregistre la nouvelle chambre en base de données
    public function store(Request $request)
    {
        $request->validate([
            'numero'       => ['required', 'string', 'max:20', 'unique:chambres,numero'],
            'batiment'     => ['required', 'string', 'max:50'],
            'etage'        => ['required', 'integer', 'min:0'],
            'type'         => ['required', 'in:unique,quadruple'],
            'prix_mensuel' => ['required', 'numeric', 'min:0'],
            'statut'       => ['required', 'in:disponible,occupee,en_maintenance'],
        ]);

        Chambre::create([
            'numero'       => strtoupper(trim($request->numero)),
            'batiment'     => strtoupper(trim($request->batiment)),
            'etage'        => $request->etage,
            'type'         => $request->type,
            'prix_mensuel' => $request->prix_mensuel,
            'statut'       => $request->statut,
        ]);

        return redirect()->route('admin.chambres.index')
               ->with('success', 'Chambre ajoutée avec succès !');
    }

    // Affiche le formulaire de modification d'une chambre
    // Laravel trouve automatiquement la chambre grâce à son ID
    public function edit(Chambre $chambre)
    {
        return view('admin.chambres.edit', compact('chambre'));
    }

    // Reçoit les données modifiées et met à jour la chambre
    public function update(Request $request, Chambre $chambre)
    {
        $request->validate([
            'numero'       => ['required', 'string', 'max:20', 'unique:chambres,numero,' . $chambre->id],
            'batiment'     => ['required', 'string', 'max:50'],
            'etage'        => ['required', 'integer', 'min:0'],
            'type'         => ['required', 'in:unique,quadruple'],
            'prix_mensuel' => ['required', 'numeric', 'min:0'],
            'statut'       => ['required', 'in:disponible,occupee,en_maintenance'],
        ]);

        $chambre->update([
            'numero'       => strtoupper(trim($request->numero)),
            'batiment'     => strtoupper(trim($request->batiment)),
            'etage'        => $request->etage,
            'type'         => $request->type,
            'prix_mensuel' => $request->prix_mensuel,
            'statut'       => $request->statut,
        ]);

        return redirect()->route('admin.chambres.index')
               ->with('success', 'Chambre modifiée avec succès !');
    }
    // Supprime une chambre
// On vérifie d'abord que la chambre n'est pas occupée
    public function destroy(Chambre $chambre)
    {
    // Empêcher la suppression d'une chambre occupée
        if ($chambre->statut === 'occupee') {
        return redirect()->route('admin.chambres.index')
               ->with('error', 'Impossible de supprimer une chambre occupée.');
    }

    $chambre->delete();

    return redirect()->route('admin.chambres.index')
           ->with('success', 'Chambre supprimée avec succès !');
}
}