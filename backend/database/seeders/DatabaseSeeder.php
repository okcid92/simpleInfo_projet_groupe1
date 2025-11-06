<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Message;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Créer un admin par défaut
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Créer un utilisateur par défaut
        $user = User::create([
            'name' => 'Utilisateur Test',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Créer quelques messages
        Message::create([
            'content' => 'Bienvenue sur la plateforme de gestion des utilisateurs !',
            'author_id' => $admin->id,
        ]);

        Message::create([
            'content' => 'N\'hésitez pas à explorer toutes les fonctionnalités disponibles.',
            'author_id' => $admin->id,
        ]);
    }
}