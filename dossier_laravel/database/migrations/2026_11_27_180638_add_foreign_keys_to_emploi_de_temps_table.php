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
        Schema::table('emploi_de_temps', function (Blueprint $table) {
            $table->foreign(['EC_ID'], 'FK_EMPLOI_DE_TEMPS_E_C_S')->references(['EC_ID'])->on('e_c_s')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['NIVEAU_ID'], 'FK_EMPLOI_DE_TEMPS_NIVEAUX')->references(['NIVEAU_ID'])->on('niveaux')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['PERSO_ID'], 'FK_EMPLOI_DE_TEMPS_PERSONNELS')->references(['PERSO_ID'])->on('personnels')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['SEMESTRE_ID_CONCERNE3'], 'FK_EMPLOI_DE_TEMPS_SEMESTRES')->references(['SEMESTRE_ID'])->on('semestres')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emploi_de_temps', function (Blueprint $table) {
            $table->dropForeign('FK_EMPLOI_DE_TEMPS_E_C_S');
            $table->dropForeign('FK_EMPLOI_DE_TEMPS_NIVEAUX');
            $table->dropForeign('FK_EMPLOI_DE_TEMPS_PERSONNELS');
            $table->dropForeign('FK_EMPLOI_DE_TEMPS_SEMESTRES');
        });
    }
};
