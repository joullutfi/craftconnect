<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Maak standaardrollen aan.
     */
    public function run(): void
    {
        Role::create([
            'name' => 'buyer',
            'description' => 'Kan producten bekijken, bestellen en reviews plaatsen.',
        ]);

        Role::create([
            'name' => 'maker',
            'description' => 'Kan eigen producten beheren en bestellingen ontvangen.',
        ]);

        Role::create([
            'name' => 'moderator',
            'description' => 'Kan gebruikers, producten en meldingen modereren.',
        ]);
    }
}