<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('choix_sondage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tentative_sondage_id')->constrained('tentatives_sondage')->cascadeOnDelete();
            $table->foreignId('question_sondage_id')->constrained('questions_sondage')->cascadeOnDelete();
            $table->integer('valeur_choisie');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('choix_sondage');
    }
};
