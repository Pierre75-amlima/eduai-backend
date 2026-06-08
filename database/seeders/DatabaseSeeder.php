<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Lancement de tous les seeders.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
        ]);
    }
}