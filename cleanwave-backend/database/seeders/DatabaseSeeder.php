<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Appeler le seeder pour créer l'admin
        $this->call([
            AdminSeeder::class,
        ]);
    }
}
