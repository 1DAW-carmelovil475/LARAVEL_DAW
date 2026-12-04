<?php

namespace Database\Seeders;

use App\Models\Editorial;
use Illuminate\Database\Seeder;

class EditorialSeeder extends Seeder
{
    public function run(): void
    {
        $editoriales = [
            ['nombre' => 'Alfaguara', 'ciudad' => 'Madrid'],
            ['nombre' => 'Anagrama', 'ciudad' => 'Barcelona'],
            ['nombre' => 'Cátedra', 'ciudad' => 'Madrid'],
            ['nombre' => 'Planeta', 'ciudad' => 'Barcelona'],
            ['nombre' => 'Tusquets', 'ciudad' => 'Barcelona'],
        ];

        foreach ($editoriales as $editorial) {
            Editorial::create($editorial);
        }
    }
}
