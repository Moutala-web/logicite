<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;

class EtudiantsImport implements ToCollection, WithHeadingRow
{
    public int $imported = 0;
    public int $skipped  = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {

            // Vérifier que les colonnes obligatoires existent
            if (empty($row['matriculeine']) || empty($row['email'])) {
                $this->skipped++;
                continue;
            }

            // Vérifier si l'INE existe déjà
            $existe = DB::table('etudiants_autorises')
                ->where('ine', $row['matriculeine'])
                ->exists();

            if ($existe) {
                $this->skipped++;
                continue;
            }

            // Insérer l'étudiant
            DB::table('etudiants_autorises')->insert([
                'ine'         => strtoupper(trim($row['matriculeine'])),
                'nom'         => strtoupper(trim($row['nom'] ?? '')),
                'prenom'      => ucfirst(strtolower(trim($row['prenom'] ?? ''))),
                'email'       => strtolower(trim($row['email'])),
                'telephone'   => null,
                'sexe'        => 'M',
                'filiere'     => null,
                'niveau'      => null,
                'est_inscrit' => false,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            $this->imported++;
        }
    }
}