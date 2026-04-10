<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reponses_sondage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_sondage_id')->constrained('questions_sondage')->cascadeOnDelete();
            $table->text('texte');
            $table->integer('valeur')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reponses_sondage');
    }
};
