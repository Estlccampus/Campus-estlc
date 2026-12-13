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
        Schema::create('emploi_de_temps', function (Blueprint $table) {
            $table->integer('SEMESTRE_ID')->primary();
            $table->integer('NIVEAU_ID')->index('fk_emploi_de_temps_niveaux');
            $table->integer('SEMESTRE_ID_CONCERNE3')->index('fk_emploi_de_temps_semestres');
            $table->integer('EC_ID')->index('fk_emploi_de_temps_e_c_s');
            $table->char('PERSO_ID')->index('fk_emploi_de_temps_personnels');
            $table->integer('NUMERO');
            $table->char('NOM');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emploi_de_temps');
    }
};
