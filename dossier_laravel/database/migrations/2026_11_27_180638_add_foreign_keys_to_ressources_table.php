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
        Schema::table('ressources', function (Blueprint $table) {
            $table->foreign(['EC_ID'], 'FK_RESSOURCES_E_C_S')->references(['EC_ID'])->on('e_c_s')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['PERSO_ID'], 'FK_RESSOURCES_PERSONNELS')->references(['PERSO_ID'])->on('personnels')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ressources', function (Blueprint $table) {
            $table->dropForeign('FK_RESSOURCES_E_C_S');
            $table->dropForeign('FK_RESSOURCES_PERSONNELS');
        });
    }
};
