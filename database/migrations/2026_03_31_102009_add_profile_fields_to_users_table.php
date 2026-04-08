<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Voeg extra profielvelden toe aan users.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Winkelkrediet van gebruiker
            $table->integer('credits')->default(0)->after('password');

            // Korte bio / profieltekst
            $table->text('bio')->nullable()->after('credits');
        });
    }

    /**
     * Verwijder de extra velden weer.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['credits', 'bio']);
        });
    }
};