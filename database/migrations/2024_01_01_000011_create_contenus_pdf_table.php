<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contenus_pdf', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contenu_id')->constrained('contenus')->cascadeOnDelete();
            $table->string('url_fichier');
            $table->integer('nombre_pages')->nullable();
            $table->bigInteger('taille_fichier')->nullable()->comment('en octets');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contenus_pdf');
    }
};
