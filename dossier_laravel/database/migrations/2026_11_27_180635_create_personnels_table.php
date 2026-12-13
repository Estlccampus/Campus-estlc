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
        Schema::create('personnels', function (Blueprint $table) {
            $table->char('PERSO_ID', 36)->primary();
            $table->integer('DIVISION_ID')->nullable()->index('fk_personnels_divisions');
            $table->integer('DEPARTEMENT_ID')->nullable()->index('fk_personnels_departement');
            $table->char('MATRICULE_PERSO')->unique();
            $table->char('NOM');
            $table->char('PRENOM')->nullable();
            $table->enum('SEXE', ['M', 'F']);
            $table->date('DATE_NAIS');
            $table->text('EMAIL');
            $table->integer('TELEPHONE');
            $table->char('ADRESSE');
            $table->char('SPECIALITE');
            $table->char('FONCTION');
            $table->enum('TYPE_PERSO',['ENSEIGNANT','NON ENSEIGNANT']);
            $table->char('password', 255);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personnels');
    }
};
