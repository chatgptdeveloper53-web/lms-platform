<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profils_apprentissage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->unique()->constrained('etudiants')->cascadeOnDelete();
            $table->enum('niveau_global', ['debutant', 'intermediaire', 'avance'])->default('debutant');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profils_apprentissage');
    }
};
