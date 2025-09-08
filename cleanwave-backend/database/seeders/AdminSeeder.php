<?php
// database/seeders/AdminSeeder.php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Vérifier si l'admin existe déjà
        if (User::where('email', 'admin@monprojet.com')->exists()) {
            $this->command->info('L\'administrateur existe déjà.');
            return;
        }

        // Créer l'administrateur initial
        $admin = User::create([
            'nom' => 'Administrateur Initial',
            'email' => 'admin@monprojet.com',
            'password' => 'AdminTemp123!', // IMPORTANT: À changer après première connexion
            'type' => User::TYPE_ADMIN,
        ]);

        $this->command->info('Administrateur créé avec succès !');
        $this->command->info('Email: admin@monprojet.com');
        $this->command->info('Mot de passe: AdminTemp123! (À CHANGER IMMÉDIATEMENT)');
    }
}
