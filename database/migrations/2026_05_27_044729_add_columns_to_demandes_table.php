<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Ajoute les nouvelles colonnes à la table demandes
    public function up(): void
    {
        Schema::table('demandes', function (Blueprint $table) {

            // Province d'origine de l'étudiant
            $table->string('province_origine', 100)->nullable()->after('chambre_id');

            // Situation familiale
            $table->enum('situation_familiale', [
                'orphelin',
                'enfant_fonctionnaire',
                'boursier',
                'autre'
            ])->nullable()->after('province_origine');

            // Filière de l'étudiant
            $table->string('filiere', 100)->nullable()->after('situation_familiale');

            // Niveau d'études
            $table->enum('niveau', [
                'Licence 1',
                'Licence 2',
                'Licence 3',
                'Master 1',
                'Master 2',
                'Doctorat'
            ])->nullable()->after('filiere');

            // Année d'inscription à l'université
            $table->year('annee_inscription')->nullable()->after('niveau');

            // Distance entre domicile et université
            $table->enum('distance_domicile', [
                'moins_5km',
                'entre_5_20km',
                'plus_20km'
            ])->nullable()->after('annee_inscription');
        });
    }

    // Supprime les colonnes ajoutées si on veut annuler
    public function down(): void
    {
        Schema::table('demandes', function (Blueprint $table) {
            $table->dropColumn([
                'province_origine',
                'situation_familiale',
                'filiere',
                'niveau',
                'annee_inscription',
                'distance_domicile',
            ]);
        });
    }
};