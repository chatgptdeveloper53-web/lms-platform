<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cours', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description')->nullable();
            $table->text('objectifs')->nullable();
            $table->enum('niveau', ['debutant', 'intermediaire', 'avance'])->default('debutant');
            $table->integer('duree_estimee')->nullable()->comment('en minutes');
            $table->date('date_creation')->nullable();
            $table->date('date_publication')->nullable();
            $table->enum('statut', ['brouillon', 'en_attente_validation', 'publie', 'archive'])->default('brouillon');
            $table->string('image_couverture')->nullable();
            $table->integer('nombre_vues')->default(0);
            $table->float('taux_completion')->default(0);
            $table->foreignId('enseignant_id')->constrained('enseignants')->cascadeOnDelete();
            $table->foreignId('categorie_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cours');
    }
};
