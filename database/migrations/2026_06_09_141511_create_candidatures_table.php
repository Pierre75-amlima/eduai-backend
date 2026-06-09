<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Création de la table des candidatures formateur.
     */
    public function up(): void
    {
        Schema::create('candidatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Informations de la candidature
            $table->string('nom_complet');
            $table->string('domaines_expertise');
            $table->text('experience');
            $table->string('cv_path')->nullable();
            $table->string('lien_linkedin')->nullable();
            $table->string('lien_portfolio')->nullable();

            // Statut de la candidature
            $table->enum('statut', ['en_attente', 'approuvee', 'refusee'])
                  ->default('en_attente');
            $table->text('motif_refus')->nullable();

            // Date de décision admin
            $table->timestamp('decide_le')->nullable();

            $table->timestamps();

            // Un utilisateur ne peut avoir qu'une seule candidature active
            $table->unique('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidatures');
    }
};