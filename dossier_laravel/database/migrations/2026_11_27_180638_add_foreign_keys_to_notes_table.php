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
        Schema::table('notes', function (Blueprint $table) {
            $table->foreign(['ETUDIANT_ID'], 'FK_NOTES_ETUDIANT')->references(['ETUDIANT_ID'])->on('etudiant')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['EC_ID'], 'FK_NOTES_E_C_S')->references(['EC_ID'])->on('e_c_s')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->dropForeign('FK_NOTES_ETUDIANT');
            $table->dropForeign('FK_NOTES_E_C_S');
        });
    }
};
