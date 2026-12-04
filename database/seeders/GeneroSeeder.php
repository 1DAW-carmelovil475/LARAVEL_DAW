<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeneroSeeder extends Seeder
{
    public function run(): void
    {
        $ahora = now();

        $generos = collect([
            'Novela', 'Poesía', 'Teatro', 'Ensayo', 'Cómic',
            'Ciencia ficción', 'Divulgación científica', 'Informática',
        ])->map(fn (string $nombre) => [
            'nombre' => $nombre,
            'created_at' => $ahora,
            'updated_at' => $ahora,
        ])->all();

        // Enfoque 2 (idempotente, 1 sola consulta):
        // si 'nombre' ya existe, solo actualiza updated_at.
        DB::table('generos')->upsert($generos, ['nombre'], ['updated_at']);

        // Enfoque 1 (idempotente, hasta 2 consultas por género):
        // foreach ($generos as $g) {
        //     \App\Models\Genero::firstOrCreate(['nombre' => $g['nombre']]);
        // }
    }
}
