<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Maak de reviews tabel aan.
     */
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Relaties
            |--------------------------------------------------------------------------
            */

            // Welke order hoort bij deze review?
            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnDelete();

            // Op welk product is de review geplaatst?
            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();

            // Welke gebruiker schreef de review?
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Review gegevens
            |--------------------------------------------------------------------------
            */

            // Score van 1 t/m 5
            $table->unsignedTinyInteger('rating');

            // Optionele reviewtekst
            $table->text('comment')->nullable();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Unieke review per order
            |--------------------------------------------------------------------------
            | Voor 1 bestelling mag maar 1 review bestaan.
            */
            $table->unique('order_id');
        });
    }

    /**
     * Verwijder de reviews tabel.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};