<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chambres', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 20)->unique();
            $table->string('batiment', 50)->nullable();
            $table->integer('etage')->default(0);
            $table->enum('type', ['unique', 'quadruple'])->default('unique');
            $table->decimal('prix_mensuel', 10, 2);
            $table->enum('statut', ['disponible', 'occupee', 'en_maintenance'])->default('disponible');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chambres');
    }
};