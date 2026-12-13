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
        Schema::table('u_e_s', function (Blueprint $table) {
            $table->foreign(['NIVEAU_ID'], 'FK_U_E_S_NIVEAUX')->references(['NIVEAU_ID'])->on('niveaux')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['SEMESTRE_ID'], 'FK_U_E_S_SEMESTRES')->references(['SEMESTRE_ID'])->on('semestres')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('u_e_s', function (Blueprint $table) {
            $table->dropForeign('FK_U_E_S_NIVEAUX');
            $table->dropForeign('FK_U_E_S_SEMESTRES');
        });
    }
};
