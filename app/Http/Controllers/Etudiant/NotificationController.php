<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Affiche toutes les notifications de l'étudiant connecté
    // Les notifications non lues apparaissent en premier
    public function index()
    {
        $notifications = Notification::where('user_id', auth()->id())
                                     ->orderBy('lue', 'asc')
                                     ->orderBy('created_at', 'desc')
                                     ->get();

        // Marquer toutes les notifications comme lues
        // dès que l'étudiant ouvre la page
        Notification::where('user_id', auth()->id())
                    ->where('lue', false)
                    ->update(['lue' => true]);

        return view('etudiant.notifications.index', compact('notifications'));
    }
}