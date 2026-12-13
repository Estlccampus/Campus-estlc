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
        Schema::table('personnels', function (Blueprint $table) {
            $table->foreign(['DEPARTEMENT_ID'], 'FK_PERSONNELS_DEPARTEMENT')->references(['DEPARTEMENT_ID'])->on('departement')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['DIVISION_ID'], 'FK_PERSONNELS_DIVISIONS')->references(['DIVISION_ID'])->on('divisions')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personnels', function (Blueprint $table) {
            $table->dropForeign('FK_PERSONNELS_DEPARTEMENT');
            $table->dropForeign('FK_PERSONNELS_DIVISIONS');
        });
    }
};
