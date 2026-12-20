<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Table des étudiants : chaque étudiant appartient à une filière
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('etudiants', function (Blueprint $table) {
            $table->id();
            $table->string('matricule', 30)->unique(); // matricule unique
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->unique();         // email unique
            $table->string('telephone', 30)->nullable();
            $table->date('date_naissance')->nullable();
            // clé étrangère vers filieres ; on interdit de supprimer une filière qui a encore des étudiants
            $table->foreignId('filiere_id')->constrained('filieres')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('etudiants');
    }
};
