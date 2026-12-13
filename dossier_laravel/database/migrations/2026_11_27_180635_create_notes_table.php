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
        Schema::create('notes', function (Blueprint $table) {
            $table->integer('NOTE_ID')->primary();
            $table->integer('EC_ID')->index('fk_notes_e_c_s');
            $table->char('ETUDIANT_ID')->index('fk_notes_etudiant');
            $table->integer('NOTE_CC')->nullable();
            $table->integer('NOTE_EXAM')->nullable();
            $table->integer('NOTE_TP')->nullable();
            $table->integer('NOTE_STAGE')->nullable();
            $table->integer('NOTE_FINALE')->nullable();
            $table->char('ANNEE_ACADEMIQUE');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
