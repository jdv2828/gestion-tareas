<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            PrioridadSeeder::class,
            EtiquetaSeeder::class,
            TareaSeeder::class,
        ]);
    }
}
