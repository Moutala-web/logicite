<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Demande;
use App\Models\Chambre;
use App\Models\Paiement;
use App\Models\Signalement;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_etudiants'  => User::where('role', 'etudiant')->count(),
            'total_chambres'   => Chambre::count(),
            'chambres_libres'  => Chambre::where('statut', 'disponible')->count(),
            'total_demandes'   => Demande::count(),
            'demandes_attente' => Demande::where('statut', 'en_attente')->count(),
            'total_paiements'  => Paiement::where('statut', 'paye')->count(),
            'signalements'     => Signalement::where('statut', 'en_attente')->count(),
        ];

        // Récupérer les demandes des 7 derniers jours pour le graphique
        // On groupe par date et on compte le nombre de demandes par jour
        $demandesParJour = Demande::select(
                                DB::raw('DATE(created_at) as date'),
                                DB::raw('COUNT(*) as total')
                            )
                            ->where('created_at', '>=', now()->subDays(7))
                            ->groupBy('date')
                            ->orderBy('date', 'asc')
                            ->get();

        // Préparer les données pour le graphique
        // Labels = dates, Data = nombre de demandes
        $labels = $demandesParJour->pluck('date')->map(function($date) {
            return \Carbon\Carbon::parse($date)->format('d/m');
        });

        $data = $demandesParJour->pluck('total');

        return view('admin.dashboard', compact('stats', 'labels', 'data'));
    }
}