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
        Schema::table('products', function (Blueprint $table) {
            // Verwijder de globale unique constraint
            $table->dropUnique('products_slug_unique');
            // Voeg een composite unique constraint toe (slug uniek per user)
            $table->unique(['user_id', 'slug']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Verwijder de composite unique constraint
            $table->dropUnique('products_user_id_slug_unique');
            // Voeg de originele unique constraint terug
            $table->unique('slug');
        });
    }
};
