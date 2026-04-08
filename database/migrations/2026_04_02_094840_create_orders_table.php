<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Maak de orders tabel aan.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Relaties
            |--------------------------------------------------------------------------
            */

            // De koper die bestelt
            $table->foreignId('buyer_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // De maker van het product
            $table->foreignId('maker_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Het product dat besteld is
            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Orderinformatie
            |--------------------------------------------------------------------------
            */

            // Prijs van het product op moment van bestellen
            $table->decimal('price', 10, 2);

            // Status van de bestelling
            // pending = nieuw
            // in_production = in productie
            // shipped = verzonden
            // rejected = geweigerd
            // refunded = terugbetaald
            $table->string('status')->default('pending');

            // Extra statusbericht van maker
            $table->text('status_message')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Verwijder de orders tabel.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};