<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AutorSeeder extends Seeder
{
    public function run(): void
    {
        $archivo = fopen(database_path('data/autores.csv'), 'r');
        fgetcsv($archivo); // saltar la cabecera

        $ahora = now();

        while (($fila = fgetcsv($archivo)) !== false) {
            if ($fila === [null]) {
                continue; // línea en blanco
            }

            [$nombre, $apellidos, $nacionalidad, $fechaNacimiento] = $fila;

            DB::table('autores')->insert([
                'nombre' => $nombre,
                'apellidos' => $apellidos,
                // celdas vacías => NULL, no cadena vacía
                'nacionalidad' => $nacionalidad !== '' ? $nacionalidad : null,
                'fecha_nacimiento' => $fechaNacimiento !== '' ? $fechaNacimiento : null,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ]);
        }

        fclose($archivo);
    }
}
