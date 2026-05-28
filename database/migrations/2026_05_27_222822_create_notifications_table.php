<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Crée la table notifications
    // Chaque notification appartient à un étudiant (user_id)
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            // L'étudiant qui reçoit la notification
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Titre de la notification ex: "Demande validée"
            $table->string('titre');

            // Message détaillé de la notification
            $table->text('message');

            // Type de notification pour afficher la bonne couleur
            $table->enum('type', ['success', 'error', 'info'])->default('info');

            // Statut : lue ou non lue
            // false = non lue → affichée en gras avec badge
            // true  = lue → marquée comme lue
            $table->boolean('lue')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};