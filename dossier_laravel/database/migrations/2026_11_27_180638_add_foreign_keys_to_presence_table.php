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
        Schema::table('presence', function (Blueprint $table) {
            $table->foreign(['ETUDIANT_ID'], 'FK_PRESENCE_ETUDIANT')->references(['ETUDIANT_ID'])->on('etudiant')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['SESSION_ID'], 'FK_PRESENCE_SESSION')->references(['SESSION_ID'])->on('session')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('presence', function (Blueprint $table) {
            $table->dropForeign('FK_PRESENCE_ETUDIANT');
            $table->dropForeign('FK_PRESENCE_SESSION');
        });
    }
};
