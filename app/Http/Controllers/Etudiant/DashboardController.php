<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $data = [
            'demande'     => \App\Models\Demande::where('user_id', $user->id)
                                ->latest()->first(),
            'paiements'   => \App\Models\Paiement::where('user_id', $user->id)
                                ->latest()->take(5)->get(),
            'signalements'=> \App\Models\Signalement::where('user_id', $user->id)
                                ->latest()->take(5)->get(),
        ];

        return view('etudiant.dashboard', compact('data'));
    }
}