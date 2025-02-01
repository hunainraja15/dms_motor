<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Production;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'role' => 'SuperAdmin',
            'phone' => '+905307886242',
            'city' => 'demo',
            'password' => Hash::make('12345678'),
        ]);

        $productions = [
            ['name' => 'In Arrivo', 'color' => '#0000FF'],
            ['name' => 'In Preparazione', 'color' => '#FFFF00'],
            ['name' => 'In Fatturazione Dealer', 'color' => '#FFA500'],
            ['name' => 'In Transito', 'color' => '#008000'],
            ['name' => 'Assegnata a Dealer', 'color' => '#FF0000'],
            ['name' => 'Controllo Qualità', 'color' => '#800080'],
            ['name' => 'MHEV Ok', 'color' => '#90EE90'],
            ['name' => 'GPL Ok', 'color' => '#006400'],
        ];
        
        foreach ($productions as $production) {
            Production::create($production);
        }
    }
}
