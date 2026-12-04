<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // El orden importa: libros dependen de autores.
        $this->call([
            GeneroSeeder::class,
            EditorialSeeder::class,
            AutorSeeder::class,
            LibroSeeder::class,
        ]);
    }
}
