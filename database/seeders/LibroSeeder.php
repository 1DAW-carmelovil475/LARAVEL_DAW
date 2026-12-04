<?php

namespace Database\Seeders;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Database\Seeder;

class LibroSeeder extends Seeder
{
    /**
     * Necesita que AutorSeeder se haya ejecutado antes (FK autor_id).
     * Los ISBN son datos de ejemplo.
     */
    public function run(): void
    {
        $libros = [
            ['9780000000011', 'Cien años de soledad', 'García Márquez', 1967],
            ['9780000000028', 'Don Quijote de la Mancha', 'de Cervantes Saavedra', 1605],
            ['9780000000035', 'Ficciones', 'Borges', 1944],
            ['9780000000042', 'La casa de los espíritus', 'Allende', 1982],
            ['9780000000059', 'Rayuela', 'Cortázar', 1963],
            ['9780000000066', 'Yo, robot', 'Asimov', 1950],
        ];

        foreach ($libros as [$isbn, $titulo, $apellidos, $anio]) {
            $autor = Autor::where('apellidos', $apellidos)->firstOrFail();

            Libro::updateOrCreate(
                ['isbn' => $isbn],
                ['titulo' => $titulo, 'anio' => $anio, 'autor_id' => $autor->id]            
            );
        }
    }
}
