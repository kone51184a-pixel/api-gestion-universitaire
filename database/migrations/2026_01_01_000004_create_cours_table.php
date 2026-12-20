<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Table des cours : chaque cours appartient à une filière et est donné par un enseignant
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cours', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();      // code unique, ex. "INF301"
            $table->string('intitule');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('volume_horaire'); // en heures
            $table->foreignId('filiere_id')->constrained('filieres')->restrictOnDelete();
            $table->foreignId('enseignant_id')->constrained('enseignants')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cours');
    }
};
