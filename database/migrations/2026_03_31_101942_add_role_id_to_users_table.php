<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Voeg role_id toe aan users tabel.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Buitenlandse sleutel naar roles tabel
            // nullable zodat migrate soepel werkt
            $table->foreignId('role_id')
                ->nullable()
                ->after('id')
                ->constrained('roles')
                ->nullOnDelete();
        });
    }

    /**
     * Verwijder role_id weer bij rollback.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('role_id');
        });
    }
};