<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\EtudiantsImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class EtudiantController extends Controller
{
    // Affiche la liste des étudiants autorisés
    public function index()
    {
        $etudiants = DB::table('etudiants_autorises')
                        ->orderBy('nom')
                        ->paginate(20);

        return view('admin.etudiants.index', compact('etudiants'));
    }

    // Affiche le formulaire d'import
    public function importForm()
    {
        return view('admin.etudiants.import');
    }

    // Traite l'import du fichier Excel
    // Request $request → contient le fichier uploadé
    public function importStore(Request $request)
    {
        // Validation → on vérifie que le fichier est bien un xlsx
        $request->validate([
            'fichier' => ['required', 'file', 'mimes:xlsx,xls'],
        ]);

        // On crée une instance de notre classe d'import
        $import = new EtudiantsImport();

        // Excel::import → lit le fichier et appelle notre classe
        Excel::import($import, $request->file('fichier'));

        return redirect()->route('admin.etudiants.index')
               ->with('success', "Import terminé : {$import->imported} étudiant(s) importé(s), {$import->skipped} ignoré(s).");
    }
}