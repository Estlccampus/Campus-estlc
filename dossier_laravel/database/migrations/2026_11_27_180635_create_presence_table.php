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
        Schema::create('presence', function (Blueprint $table) {
            $table->integer('PRESENCE_ID')->primary();
            $table->integer('SESSION_ID')->index('fk_presence_session');
            $table->char('ETUDIANT_ID')->index('fk_presence_etudiant');
            $table->enum('STATUT',['ABSENT','PRESENT']);
            $table->date('DATE_SCAN');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presence');
    }
};
