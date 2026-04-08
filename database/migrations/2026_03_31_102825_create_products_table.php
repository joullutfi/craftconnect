<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Maak de products tabel aan.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Basisinformatie
            |--------------------------------------------------------------------------
            */

            // Naam van het product
            $table->string('name');

            // Unieke slug voor URL's
            // Voorbeeld: handgemaakte-ring
            $table->string('slug')->unique();

            // Beschrijving van het product
            $table->text('description');

            /*
            |--------------------------------------------------------------------------
            | Extra info uit de casus
            |--------------------------------------------------------------------------
            */

            // Type product (Sieraden, Keramiek, etc)
            $table->string('type')->nullable();

            // Materiaal (hout, zilver, klei)
            $table->string('material')->nullable();

            // Productietijd in dagen
            $table->integer('production_time')->nullable();

            // Complexiteit (laag, gemiddeld, hoog)
            $table->string('complexity')->nullable();

            // Duurzaamheid / onderhoud
            $table->string('durability')->nullable();

            // Unieke eigenschappen
            $table->text('unique_features')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Verkoop
            |--------------------------------------------------------------------------
            */

            // Prijs in credits
            $table->integer('price')->default(0);

            // Status
            // draft = nog niet zichtbaar
            // active = zichtbaar
            // hidden = verborgen
            $table->string('status')->default('draft');

            /*
            |--------------------------------------------------------------------------
            | Relaties
            |--------------------------------------------------------------------------
            */

            // Maker (user)
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Category (maken we hierna)
            $table->foreignId('category_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Verwijder de tabel
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};