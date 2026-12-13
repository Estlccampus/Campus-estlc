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
        Schema::create('etudiant', function (Blueprint $table) {
            $table->char('ETUDIANT_ID')->primary();
            $table->integer('NIVEAU_ID')->index('fk_etudiant_niveaux');
            $table->char('MATRICULE')->unique();
            $table->char('NOM');
            $table->char('PRENOM');
            $table->enum('SEXE', ['M', 'F']);
            $table->date('DATE_NAIS');
            $table->char('LIEU_NAIS');
            $table->char('NATIONALITE', 32);
            $table->text('EMAIL');
            $table->integer('TELEPHONE')->nullable();
            $table->char('ADRESSE');
            $table->char('password', 255);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etudiant');
    }
};
