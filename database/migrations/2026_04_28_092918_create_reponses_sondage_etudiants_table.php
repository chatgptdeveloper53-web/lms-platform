<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reponses_sondage_etudiants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->constrained('etudiants')->onDelete('cascade');
            $table->enum('learning_style', ['visual', 'auditory', 'reading', 'kinesthetic']);
            $table->enum('goal', ['career', 'hobby', 'degree', 'improvement']);
            $table->enum('experience', ['beginner', 'intermediate', 'advanced']);
            $table->text('feedback')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reponses_sondage_etudiants');
    }
};
