<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Création du compte administrateur par défaut.
     */
    public function run(): void
    {
        User::create([
            'name'     => 'Admin EduAI',
            'email'    => 'admin@eduai.com',
            'password' => 'admin12345',
            'role'     => 'admin',
        ]);

        $this->command->info('✅ Compte admin créé : admin@eduai.com / admin12345');
    }
}