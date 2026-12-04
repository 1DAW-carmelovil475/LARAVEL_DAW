<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Genero extends Model
{
    protected $table = 'generos';

    public function libros(): BelongsToMany
    {
        return $this->belongsToMany(Libro::class);
    }
}
