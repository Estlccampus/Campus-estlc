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
        Schema::table('e_c_s', function (Blueprint $table) {
            $table->foreign(['UE_ID'], 'FK_E_C_S_U_E_S')->references(['UE_ID'])->on('u_e_s')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('e_c_s', function (Blueprint $table) {
            $table->dropForeign('FK_E_C_S_U_E_S');
        });
    }
};
