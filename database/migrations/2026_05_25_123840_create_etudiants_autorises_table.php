<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('etudiants_autorises', function (Blueprint $table) {
            $table->id();
            $table->string('ine', 20)->unique();
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->string('email', 100)->unique();
            $table->string('telephone', 20)->nullable();
            $table->enum('sexe', ['M', 'F']);
            $table->string('filiere', 100)->nullable();
            $table->string('niveau', 20)->nullable();
            $table->boolean('est_inscrit')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('etudiants_autorises');
    }
};