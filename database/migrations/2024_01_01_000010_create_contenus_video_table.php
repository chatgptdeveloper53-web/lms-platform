<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contenus_video', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contenu_id')->constrained('contenus')->cascadeOnDelete();
            $table->string('url');
            $table->integer('duree')->nullable()->comment('en secondes');
            $table->string('resolution')->nullable();
            $table->boolean('sous_titres')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contenus_video');
    }
};
