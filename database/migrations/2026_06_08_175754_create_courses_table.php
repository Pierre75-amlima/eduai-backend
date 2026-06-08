<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Création de la table des cours.
     */
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('titre');
            $table->text('description');
            $table->string('image_couverture')->nullable();
            $table->enum('niveau', ['debutant', 'intermediaire', 'avance']);
            $table->decimal('prix', 8, 2)->default(0);
            $table->boolean('est_publie')->default(false);

            // Statut de validation admin
            $table->enum('statut', ['brouillon', 'soumis', 'en_revision', 'publie', 'rejete'])
                  ->default('brouillon');
            $table->text('commentaire_admin')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};