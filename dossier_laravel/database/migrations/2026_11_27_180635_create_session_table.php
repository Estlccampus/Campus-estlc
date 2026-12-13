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
        Schema::create('session', function (Blueprint $table) {
            $table->integer('SESSION_ID')->primary();
            $table->integer('SALLE_ID')->index('fk_session_salles');
            $table->integer('EC_ID')->index('fk_session_e_c_s');
            $table->char('QR_CODE');
            $table->boolean('LIMITE');
            $table->date('DATE_SESSION');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('session');
    }
};
