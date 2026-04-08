<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed de database met basisdata.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Seeders aanroepen
        |--------------------------------------------------------------------------
        | Hier roepen we alle andere seeders aan.
        | Dit gebeurt automatisch bij:
        | php artisan migrate:fresh --seed
        */
        $this->call([
            RoleSeeder::class,
            CategorySeeder::class,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Rollen ophalen
        |--------------------------------------------------------------------------
        | We halen de rollen op zodat we hun ID kunnen gebruiken
        */
        $buyerRole = Role::where('name', 'buyer')->first();
        $makerRole = Role::where('name', 'maker')->first();
        $moderatorRole = Role::where('name', 'moderator')->first();

        /*
        |--------------------------------------------------------------------------
        | Gebruikers aanmaken
        |--------------------------------------------------------------------------
        */

        // Moderator gebruiker
        User::create([
            'name' => 'Moderator User',
            'email' => 'moderator@example.com',
            'password' => 'password', // Laravel hashed dit automatisch
            'role_id' => $moderatorRole->id,
            'credits' => 1000,
            'bio' => 'Ik beheer het platform.',
        ]);

        // Maker gebruiker
        User::create([
            'name' => 'Maker User',
            'email' => 'maker@example.com',
            'password' => 'password',
            'role_id' => $makerRole->id,
            'credits' => 500,
            'bio' => 'Ik maak handgemaakte producten.',
        ]);

        // Buyer gebruiker
        User::create([
            'name' => 'Buyer User',
            'email' => 'buyer@example.com',
            'password' => 'password',
            'role_id' => $buyerRole->id,
            'credits' => 750,
            'bio' => 'Ik koop graag creatieve producten.',
        ]);
    }
}