<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('campagne_id')->constrained('campagnes')->onDelete('cascade');

            // chambre_id est NULL au départ
            // L'admin assignera la chambre lors de la validation
            $table->foreignId('chambre_id')->nullable()->constrained('chambres')->onDelete('set null');

            // Type de chambre souhaité par l'étudiant
            $table->enum('type_chambre_souhaite', ['unique', 'quadruple'])->default('unique');

            // Informations personnelles de l'étudiant
            $table->string('province_origine', 100);
            $table->enum('situation_familiale', [
                'orphelin',
                'enfant_fonctionnaire',
                'boursier',
                'autre'
            ]);

            // Informations académiques
            $table->string('filiere', 100);
            $table->enum('niveau', [
                'Licence 1',
                'Licence 2',
                'Licence 3',
                'Master 1',
                'Master 2',
                'Doctorat'
            ]);
            $table->year('annee_inscription');

            // Distance entre domicile et université
            $table->enum('distance_domicile', [
                'moins_5km',
                'entre_5_20km',
                'plus_20km'
            ]);

            // Statut de la demande
            $table->enum('statut', ['en_attente', 'validee', 'refusee'])->default('en_attente');
            $table->text('motif_refus')->nullable();
            $table->text('observations')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes');
    }
};